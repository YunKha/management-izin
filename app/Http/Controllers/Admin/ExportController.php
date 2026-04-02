<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\LeaveRequestExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function export(Request $request)
    {
        $filters = $request->only(['status', 'jenis', 'department_id', 'date_from', 'date_to']);
        $filename = 'laporan-izin-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new LeaveRequestExport($filters), $filename);
    }
}
