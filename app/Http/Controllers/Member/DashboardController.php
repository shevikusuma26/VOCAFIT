<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $membership = $user->getActiveMembership();

        $stats = [
            'total_attendance' => Attendance::where('user_id', $user->id)->count(),
            'monthly_attendance' => Attendance::where('user_id', $user->id)
                ->whereMonth('check_in_at', now()->month)
                ->count(),
            'days_remaining' => $membership ? $membership->daysRemaining() : 0,
            'total_payments' => $user->payments()->where('status', 'verified')->sum('amount'),
        ];

        $recentAttendances = Attendance::where('user_id', $user->id)
            ->latest('check_in_at')
            ->take(5)
            ->get();

        $notifications = $user->userNotifications()
            ->where('is_read', false)
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact('user', 'membership', 'stats', 'recentAttendances', 'notifications'));
    }
}
