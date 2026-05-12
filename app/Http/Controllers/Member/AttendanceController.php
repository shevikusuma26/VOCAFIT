<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $attendances = Attendance::where('user_id', $user->id)
            ->latest('check_in_at')
            ->paginate(15);

        $totalCount   = Attendance::where('user_id', $user->id)->count();
        $monthlyCount = Attendance::where('user_id', $user->id)
            ->whereMonth('check_in_at', now()->month)
            ->whereYear('check_in_at', now()->year)
            ->count();
        $weeklyCount  = Attendance::where('user_id', $user->id)
            ->whereBetween('check_in_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // Average per week (total / weeks since joining)
        $weeksActive = max(1, now()->diffInWeeks($user->created_at) ?: 1);
        $avgPerWeek  = round($totalCount / $weeksActive, 1);

        $stats = [
            'total'        => $totalCount,
            'monthly'      => $monthlyCount,
            'weekly'       => $weeklyCount,
            'avg_per_week' => $avgPerWeek,
        ];

        return view('member.attendance', compact('attendances', 'stats'));
    }
}
