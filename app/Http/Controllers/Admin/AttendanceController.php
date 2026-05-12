<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Membership;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->latest()->paginate(30);
        return view('admin.attendances.index', compact('attendances'));
    }

    public function scan()
    {
        return view('admin.attendances.scan');
    }

    public function processQr(Request $request)
    {
        $request->validate(['qr_token' => 'required|string']);

        $user = User::where('qr_token', $request->qr_token)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'QR Code tidak valid atau tidak ditemukan.'], 404);
        }

        if ($user->status !== 'active') {
            return response()->json(['success' => false, 'message' => 'Akun member tidak aktif.'], 403);
        }

        $membership = $user->getActiveMembership();

        if (!$membership) {
            return response()->json([
                'success' => false,
                'message' => "Member {$user->name} tidak memiliki membership aktif.",
            ], 403);
        }

        // Check if already checked in today
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('check_in_at', today())
            ->where('type', 'gym')
            ->first();

        if ($todayAttendance) {
            return response()->json([
                'success' => true,
                'already_checked' => true,
                'message' => "{$user->name} sudah absen hari ini pada " . $todayAttendance->check_in_at->format('H:i'),
                'user' => [
                    'name' => $user->name,
                    'category' => $user->category_label,
                    'membership_end' => $membership->end_date->format('d M Y'),
                ],
            ]);
        }

        // Record attendance
        Attendance::create([
            'user_id' => $user->id,
            'membership_id' => $membership->id,
            'check_in_at' => now(),
            'type' => 'gym',
            'recorded_by' => 'qr_scan',
        ]);

        return response()->json([
            'success' => true,
            'already_checked' => false,
            'message' => "Absensi berhasil! Selamat datang, {$user->name}!",
            'user' => [
                'name' => $user->name,
                'category' => $user->category_label,
                'membership_end' => $membership->end_date->format('d M Y'),
                'days_remaining' => $membership->daysRemaining(),
            ],
        ]);
    }
}
