<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Today's leaves
        $todayLeaves = LeaveRequest::with(['user.department'])
            ->today()
            ->get();

        // Statistics
        $totalPending = LeaveRequest::pending()->count();
        $totalApproved = LeaveRequest::approved()->count();
        $totalRejected = LeaveRequest::rejected()->count();
        $totalRequests = LeaveRequest::count();

        // Monthly stats
        $monthlyStats = LeaveRequest::selectRaw('jenis, COUNT(*) as total')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        // Recent requests
        $recentRequests = LeaveRequest::with(['user.department'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $departments = Department::all();

        return view('admin.dashboard', compact(
            'todayLeaves', 'totalPending', 'totalApproved',
            'totalRejected', 'totalRequests', 'monthlyStats',
            'recentRequests', 'departments'
        ));
    }
}
