<?php

namespace App\Http\Controllers\Coach;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    public function index()
    {
        $classes = GymClass::where('coach_id', Auth::id())
            ->orderBy('schedule_date', 'desc')
            ->get();
        return view('coach.classes.index', compact('classes'));
    }

    public function show(GymClass $class)
    {
        if ($class->coach_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }
        $bookings = $class->bookings()->with('user')->get();
        return view('coach.classes.show', compact('class', 'bookings'));
    }

    public function markAttendance(Request $request, Booking $booking)
    {
        if ($booking->gymClass->coach_id !== Auth::id()) abort(403);
        $booking->update([
            'status'      => 'attended',
            'attended'    => true,
            'attended_at' => now(),
        ]);
        return back()->with('success', "{$booking->user->name} berhasil diabsensi.");
    }

    public function markAbsent(Booking $booking)
    {
        if ($booking->gymClass->coach_id !== Auth::id()) abort(403);
        $booking->update(['status' => 'absent', 'attended' => false]);
        return back()->with('success', "{$booking->user->name} ditandai tidak hadir.");
    }

    public function addNote(Request $request, Booking $booking)
    {
        if ($booking->gymClass->coach_id !== Auth::id()) abort(403);
        $request->validate(['note' => 'required|string|max:500']);
        $booking->update(['coach_note' => $request->note]);
        return back()->with('success', 'Catatan berhasil disimpan.');
    }
}
