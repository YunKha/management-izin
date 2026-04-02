<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\Department;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\LeaveRequestStatusChanged;
use App\Services\GoogleSheetsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = LeaveRequest::with(['user.department', 'approver']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by jenis
        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        // Filter by department
        if ($request->filled('department_id')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('tanggal_mulai', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('tanggal_selesai', '<=', $request->date_to);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('nip', 'like', '%' . $request->search . '%');
            });
        }

        $leaveRequests = $query->orderBy('created_at', 'desc')->paginate(15);
        $departments = Department::all();

        return view('admin.leave-requests.index', compact('leaveRequests', 'departments'));
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $leaveRequest->load(['user.department', 'approver', 'activityLogs.user']);

        return view('admin.leave-requests.show', compact('leaveRequest'));
    }

    public function approve(LeaveRequest $leaveRequest)
    {
        if (!$leaveRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'leave_request_id' => $leaveRequest->id,
            'action' => 'approved',
            'description' => 'Pengajuan disetujui oleh ' . Auth::user()->name,
        ]);

        // Send notification to employee and all admins
        $admins = User::where('role', 'admin')->get();
        $notifiables = $admins->merge([$leaveRequest->user]);
        Notification::send($notifiables, new LeaveRequestStatusChanged($leaveRequest));

        // Sync to Google Sheets
        try {
            $sheetsService = app(GoogleSheetsService::class);
            $sheetsService->syncLeaveToSheet($leaveRequest);

            ActivityLog::create([
                'user_id' => Auth::id(),
                'leave_request_id' => $leaveRequest->id,
                'action' => 'synced_to_sheets',
                'description' => 'Data disinkronkan ke Google Sheets',
            ]);
        } catch (\Exception $e) {
            // Log error but don't fail the approval
            ActivityLog::create([
                'user_id' => Auth::id(),
                'leave_request_id' => $leaveRequest->id,
                'action' => 'sheets_sync_failed',
                'description' => 'Gagal sinkron ke Google Sheets: ' . $e->getMessage(),
            ]);
        }

        return back()->with('success', 'Pengajuan berhasil disetujui!');
    }

    public function reject(Request $request, LeaveRequest $leaveRequest)
    {
        if (!$leaveRequest->isPending()) {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $leaveRequest->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'leave_request_id' => $leaveRequest->id,
            'action' => 'rejected',
            'description' => 'Pengajuan ditolak oleh ' . Auth::user()->name . '. Alasan: ' . $request->rejection_reason,
        ]);

        // Send notification
        $admins = User::where('role', 'admin')->get();
        $notifiables = $admins->merge([$leaveRequest->user]);
        Notification::send($notifiables, new LeaveRequestStatusChanged($leaveRequest));

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }
}
