<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_members' => User::role('member')->count(),
            'active_members' => User::role('member')->where('status', 'active')
                ->whereHas('memberships', fn($q) => $q->where('status', 'active'))
                ->count(),
            'pending_members' => User::role('member')->where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'verified')
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'today_attendance' => Attendance::whereDate('check_in_at', today())->count(),
            'monthly_attendance' => Attendance::whereMonth('check_in_at', now()->month)->count(),
        ];

        // Attendance data for last 7 days
        $attendanceChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $attendanceChart[] = [
                'date' => $date->format('d M'),
                'count' => Attendance::whereDate('check_in_at', $date->toDateString())->count(),
            ];
        }

        // Revenue data for last 6 months
        $revenueChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenueChart[] = [
                'month' => $date->locale('id')->translatedFormat('M Y'),
                'amount' => Payment::where('status', 'verified')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('amount'),
            ];
        }

        $recentPayments = Payment::with(['user', 'membershipPrice'])
            ->latest()
            ->take(5)
            ->get();

        $recentMembers = User::role('member')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'attendanceChart', 'revenueChart',
            'recentPayments', 'recentMembers'
        ));
    }
}
