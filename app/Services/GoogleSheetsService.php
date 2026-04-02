<?php

namespace App\Services;

use App\Models\LeaveRequest;
use Google\Client;
use Google\Service\Sheets;
use Google\Service\Sheets\ValueRange;
use Google\Service\Sheets\BatchUpdateSpreadsheetRequest;
use Google\Service\Sheets\Request as SheetsRequest;
use Google\Service\Sheets\CellData;
use Google\Service\Sheets\CellFormat;
use Google\Service\Sheets\Color;
use Google\Service\Sheets\GridRange;
use Google\Service\Sheets\RepeatCellRequest;
use Google\Service\Sheets\RowData;
use Google\Service\Sheets\ExtendedValue;

class GoogleSheetsService
{
    protected ?Sheets $sheetsService = null;
    protected string $spreadsheetId;

    public function __construct()
    {
        $this->spreadsheetId = config('services.google.sheet_id', '');
    }

    protected function getService(): Sheets
    {
        if ($this->sheetsService) {
            return $this->sheetsService;
        }

        $credentialsPath = config('services.google.credentials_path');

        if (!$credentialsPath || !file_exists($credentialsPath)) {
            throw new \Exception('Google Sheets credentials file not found. Please configure GOOGLE_CREDENTIALS_PATH in .env');
        }

        $client = new Client();
        $client->setApplicationName('Manajemen Izin Karyawan');
        $client->setScopes([Sheets::SPREADSHEETS]);
        $client->setAuthConfig($credentialsPath);

        $this->sheetsService = new Sheets($client);
        return $this->sheetsService;
    }

    public function syncLeaveToSheet(LeaveRequest $leaveRequest): void
    {
        if (empty($this->spreadsheetId)) {
            throw new \Exception('Google Sheet ID not configured.');
        }

        $service = $this->getService();
        $employeeName = $leaveRequest->user->name;

        // Get all data from the sheet
        $range = 'Sheet1!A:I'; // Tanggal, MT, Supir, Karnet, AMT 1, AMT 2, Keterangan, IZIN, SAKIT
        $response = $service->spreadsheets_values->get($this->spreadsheetId, $range);
        $values = $response->getValues();

        if (empty($values)) {
            throw new \Exception('Google Sheet is empty or inaccessible.');
        }

        // Find header row to determine column indices
        $headers = $values[0] ?? [];
        $colIndices = $this->findColumnIndices($headers);

        // Process each date in the leave range
        $startDate = $leaveRequest->tanggal_mulai;
        $endDate = $leaveRequest->tanggal_selesai;

        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $this->processDateRow($service, $values, $colIndices, $currentDate, $employeeName, $leaveRequest->jenis);
            $currentDate->addDay();
        }
    }

    protected function findColumnIndices(array $headers): array
    {
        $indices = [];
        $columnMap = [
            'tanggal' => ['TANGGAL', 'Tanggal', 'tanggal', 'DATE'],
            'amt1' => ['AMT 1', 'AMT1', 'amt 1', 'amt1'],
            'amt2' => ['AMT 2', 'AMT2', 'amt 2', 'amt2'],
            'izin' => ['IZIN', 'Izin', 'izin'],
            'sakit' => ['SAKIT', 'Sakit', 'sakit'],
            'cuti' => ['CUTI', 'Cuti', 'cuti'],
        ];

        foreach ($columnMap as $key => $possibleNames) {
            foreach ($headers as $index => $header) {
                $header = trim($header);
                if (in_array($header, $possibleNames)) {
                    $indices[$key] = $index;
                    break;
                }
            }
        }

        return $indices;
    }

    protected function processDateRow(Sheets $service, array $values, array $colIndices, $date, string $employeeName, string $jenis): void
    {
        $dateStr = $date->format('Y-m-d');
        $dateFormats = [
            $date->format('Y-m-d'),
            $date->format('d/m/Y'),
            $date->format('d-m-Y'),
            $date->format('m/d/Y'),
            $date->format('d F Y'),
        ];

        $rowIndex = null;
        foreach ($values as $index => $row) {
            if ($index === 0) continue; // Skip header
            if (empty($row[0])) continue;

            $cellDate = trim($row[0]);
            if (in_array($cellDate, $dateFormats)) {
                $rowIndex = $index;
                break;
            }
        }

        if ($rowIndex === null) {
            return; // Date row not found, skip
        }

        // Find employee in AMT 1 or AMT 2
        $foundInColumn = null;
        if (isset($colIndices['amt1'])) {
            $amt1Value = trim($values[$rowIndex][$colIndices['amt1']] ?? '');
            if (stripos($amt1Value, $employeeName) !== false) {
                $foundInColumn = 'amt1';
            }
        }
        if (!$foundInColumn && isset($colIndices['amt2'])) {
            $amt2Value = trim($values[$rowIndex][$colIndices['amt2']] ?? '');
            if (stripos($amt2Value, $employeeName) !== false) {
                $foundInColumn = 'amt2';
            }
        }

        // Determine target column based on jenis
        $targetColKey = match($jenis) {
            'izin' => 'izin',
            'sakit' => 'sakit',
            'cuti' => 'cuti',
            default => null,
        };

        if (!$targetColKey || !isset($colIndices[$targetColKey])) {
            return;
        }

        $targetColIndex = $colIndices[$targetColKey];
        $targetColLetter = $this->columnToLetter($targetColIndex);

        // Clear source column if found
        if ($foundInColumn && isset($colIndices[$foundInColumn])) {
            $sourceColLetter = $this->columnToLetter($colIndices[$foundInColumn]);
            $clearRange = "Sheet1!{$sourceColLetter}" . ($rowIndex + 1);
            $clearBody = new ValueRange(['values' => [['']]]);
            $service->spreadsheets_values->update(
                $this->spreadsheetId, $clearRange, $clearBody,
                ['valueInputOption' => 'RAW']
            );
        }

        // Write employee name to target column
        $targetRange = "Sheet1!{$targetColLetter}" . ($rowIndex + 1);
        $existingValue = trim($values[$rowIndex][$targetColIndex] ?? '');

        // Don't duplicate - check if name already exists
        if (stripos($existingValue, $employeeName) !== false) {
            return;
        }

        $newValue = $existingValue ? $existingValue . ', ' . $employeeName : $employeeName;
        $body = new ValueRange(['values' => [[$newValue]]]);
        $service->spreadsheets_values->update(
            $this->spreadsheetId, $targetRange, $body,
            ['valueInputOption' => 'RAW']
        );

        // Apply color to the target cell
        $this->applyColor($service, $rowIndex, $targetColIndex, $jenis);
    }

    protected function applyColor(Sheets $service, int $rowIndex, int $colIndex, string $jenis): void
    {
        $color = match($jenis) {
            'izin' => new Color(['red' => 1.0, 'green' => 1.0, 'blue' => 0.0, 'alpha' => 1.0]), // Yellow
            'sakit' => new Color(['red' => 1.0, 'green' => 0.0, 'blue' => 0.0, 'alpha' => 1.0]), // Red
            'cuti' => new Color(['red' => 0.0, 'green' => 0.7, 'blue' => 1.0, 'alpha' => 1.0]), // Blue
            default => null,
        };

        if (!$color) return;

        $request = new BatchUpdateSpreadsheetRequest([
            'requests' => [
                new SheetsRequest([
                    'repeatCell' => new RepeatCellRequest([
                        'range' => new GridRange([
                            'sheetId' => 0,
                            'startRowIndex' => $rowIndex,
                            'endRowIndex' => $rowIndex + 1,
                            'startColumnIndex' => $colIndex,
                            'endColumnIndex' => $colIndex + 1,
                        ]),
                        'cell' => new CellData([
                            'userEnteredFormat' => new CellFormat([
                                'backgroundColor' => $color,
                            ]),
                        ]),
                        'fields' => 'userEnteredFormat.backgroundColor',
                    ]),
                ]),
            ],
        ]);

        $service->spreadsheets->batchUpdate($this->spreadsheetId, $request);
    }

    protected function columnToLetter(int $columnIndex): string
    {
        $letter = '';
        $columnIndex++;
        while ($columnIndex > 0) {
            $columnIndex--;
            $letter = chr(65 + ($columnIndex % 26)) . $letter;
            $columnIndex = intdiv($columnIndex, 26);
        }
        return $letter;
    }
}
