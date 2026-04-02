<?php

namespace App\Exports;

use App\Models\LeaveRequest;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LeaveRequestExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        $query = LeaveRequest::with(['user.department', 'approver']);

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['jenis'])) {
            $query->where('jenis', $this->filters['jenis']);
        }

        if (!empty($this->filters['department_id'])) {
            $query->whereHas('user', function ($q) {
                $q->where('department_id', $this->filters['department_id']);
            });
        }

        if (!empty($this->filters['date_from'])) {
            $query->where('tanggal_mulai', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->where('tanggal_selesai', '<=', $this->filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'NIP',
            'Departemen',
            'Posisi',
            'Jenis',
            'Tanggal Mulai',
            'Tanggal Selesai',
            'Alasan',
            'Status',
            'Diproses Oleh',
            'Alasan Penolakan',
            'Tanggal Pengajuan',
        ];
    }

    public function map($leaveRequest): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $leaveRequest->user->name,
            $leaveRequest->user->nip,
            $leaveRequest->user->department?->name ?? '-',
            $leaveRequest->user->position ?? '-',
            ucfirst($leaveRequest->jenis),
            $leaveRequest->tanggal_mulai->format('d/m/Y'),
            $leaveRequest->tanggal_selesai->format('d/m/Y'),
            $leaveRequest->alasan,
            ucfirst($leaveRequest->status),
            $leaveRequest->approver?->name ?? '-',
            $leaveRequest->rejection_reason ?? '-',
            $leaveRequest->created_at->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E40AF'],
                ],
            ],
        ];
    }
}
