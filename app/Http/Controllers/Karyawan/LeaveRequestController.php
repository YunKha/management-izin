<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\LeaveRequestCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = LeaveRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('karyawan.leave-requests.index', compact('leaveRequests'));
    }

    public function dashboard()
    {
        $user = Auth::user();
        $totalRequests = LeaveRequest::where('user_id', $user->id)->count();
        $pendingRequests = LeaveRequest::where('user_id', $user->id)->pending()->count();
        $approvedRequests = LeaveRequest::where('user_id', $user->id)->approved()->count();
        $rejectedRequests = LeaveRequest::where('user_id', $user->id)->rejected()->count();

        $recentRequests = LeaveRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('karyawan.dashboard', compact(
            'user', 'totalRequests', 'pendingRequests',
            'approvedRequests', 'rejectedRequests', 'recentRequests'
        ));
    }

    public function create()
    {
        return view('karyawan.leave-requests.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'jenis' => 'required|in:izin,cuti,sakit',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|string|max:1000',
            'file_surat' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ];

        // File wajib untuk sakit
        if ($request->jenis === 'sakit') {
            $rules['file_surat'] = 'required|file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules, [
            'file_surat.required' => 'File surat keterangan sakit wajib diunggah.',
            'jenis.required' => 'Jenis pengajuan wajib dipilih.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai harus hari ini atau setelahnya.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);

        $filePath = null;
        if ($request->hasFile('file_surat')) {
            $filePath = $request->file('file_surat')->store('surat', 'public');
        }

        $leaveRequest = LeaveRequest::create([
            'user_id' => Auth::id(),
            'jenis' => $validated['jenis'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'alasan' => $validated['alasan'],
            'file_surat' => $filePath,
            'status' => 'pending',
        ]);

        // Log activity
        ActivityLog::create([
            'user_id' => Auth::id(),
            'leave_request_id' => $leaveRequest->id,
            'action' => 'created',
            'description' => 'Pengajuan ' . $leaveRequest->jenis . ' dibuat oleh ' . Auth::user()->name,
        ]);

        // Notify admins
        $admins = User::where('role', 'admin')->get();
        Notification::send($admins, new LeaveRequestCreated($leaveRequest));

        return redirect()->route('karyawan.leave-requests.index')
            ->with('success', 'Pengajuan berhasil dikirim!');
    }

    public function show(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== Auth::id()) {
            abort(403);
        }

        $leaveRequest->load(['user.department', 'approver', 'activityLogs.user']);

        return view('karyawan.leave-requests.show', compact('leaveRequest'));
    }
}
