<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function index()
    {
        $members = User::role('member')->with('memberships')->latest()->get();
        return view('admin.members.index', compact('members'));
    }

    public function show(User $user)
    {
        $user->load(['memberships.payment', 'attendances', 'payments', 'bookings.gymClass']);
        return view('admin.members.show', compact('user'));
    }

    public function verify(User $user)
    {
        $user->update([
            'status' => 'active',
            'qr_token' => Str::random(32),
            'rejection_note' => null,
        ]);

        // Send notification
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Akun Anda Telah Diverifikasi',
            'message' => 'Selamat! Akun VOCAFIT Anda telah diverifikasi oleh admin. Silakan login dan beli paket membership.',
            'type' => 'success',
            'icon' => 'bi-check-circle',
        ]);

        return back()->with('success', "Akun {$user->name} berhasil diverifikasi.");
    }

    public function reject(Request $request, User $user)
    {
        $request->validate(['rejection_note' => 'required|string']);

        $user->update([
            'status' => 'inactive',
            'rejection_note' => $request->rejection_note,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'title' => 'Akun Anda Ditolak',
            'message' => 'Maaf, akun Anda ditolak oleh admin. Alasan: ' . $request->rejection_note,
            'type' => 'danger',
            'icon' => 'bi-x-circle',
        ]);

        return back()->with('success', "Akun {$user->name} telah ditolak.");
    }

    public function activate(User $user)
    {
        if (!$user->qr_token) {
            $user->qr_token = Str::random(32);
        }
        $user->update(['status' => 'active']);
        return back()->with('success', "Akun {$user->name} diaktifkan.");
    }

    public function deactivate(User $user)
    {
        $user->update(['status' => 'inactive']);
        return back()->with('success', "Akun {$user->name} dinonaktifkan.");
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member berhasil dihapus.');
    }
}
