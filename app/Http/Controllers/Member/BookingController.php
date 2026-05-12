<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $classes = GymClass::where('status', 'active')
            ->where('schedule_date', '>=', now()->toDateString())
            ->with(['coach', 'bookings'])
            ->orderBy('schedule_date')
            ->orderBy('schedule_time')
            ->get();

        $myBookings = $user->bookings()
            ->with('gymClass.coach')
            ->latest()
            ->get();

        return view('member.booking', compact('classes', 'myBookings', 'user'));
    }

    public function book(GymClass $class)
    {
        $user = Auth::user();

        if (!$user->hasActiveMembership()) {
            return back()->with('error', 'Anda harus memiliki membership aktif untuk booking kelas.');
        }

        if ($class->isFullyBooked()) {
            return back()->with('error', 'Kelas sudah penuh. Kapasitas telah tercapai.');
        }

        if ($user->bookings()->where('class_id', $class->id)->exists()) {
            return back()->with('error', 'Anda sudah mendaftar di kelas ini.');
        }

        Booking::create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'status' => 'booked',
            'booked_at' => now(),
        ]);

        return back()->with('success', "Berhasil mendaftar kelas {$class->name}!");
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak berhak membatalkan booking ini.');
        }

        $booking->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
