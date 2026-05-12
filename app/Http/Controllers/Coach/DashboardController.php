<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $upcomingClasses = GymClass::where('coach_id', $user->id)
            ->where('schedule_date', '>=', now()->toDateString())
            ->where('status', 'active')
            ->orderBy('schedule_date')
            ->orderBy('schedule_time')
            ->take(5)
            ->get();

        $stats = [
            'total_classes'  => GymClass::where('coach_id', $user->id)->count(),
            'today_classes'  => GymClass::where('coach_id', $user->id)
                ->whereDate('schedule_date', today())
                ->where('status', 'active')
                ->count(),
            'total_bookings' => Booking::whereHas('gymClass', fn($q) => $q->where('coach_id', $user->id))
                ->where('status', '!=', 'cancelled')
                ->count(),
            'total_attended' => Booking::whereHas('gymClass', fn($q) => $q->where('coach_id', $user->id))
                ->where('attended', true)
                ->count(),
        ];

        return view('coach.dashboard', compact('user', 'upcomingClasses', 'stats'));
    }
}
