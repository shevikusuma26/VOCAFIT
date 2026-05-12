<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Membership;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['user', 'membership', 'membershipPrice'])
            ->latest()
            ->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $payment->load(['user', 'membership', 'membershipPrice', 'verifiedBy']);
        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Payment $payment)
    {
        // Update payment status
        $payment->update([
            'status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Activate membership
        if ($payment->membership) {
            $payment->membership->update(['status' => 'active']);
        }

        // Give QR token to user if not exist
        $user = $payment->user;
        if (!$user->qr_token) {
            $user->update(['qr_token' => Str::random(32)]);
        }

        // Send notification
        Notification::create([
            'user_id' => $payment->user_id,
            'title' => 'Pembayaran Berhasil Diverifikasi',
            'message' => 'Pembayaran membership Anda sebesar ' . $payment->formatted_amount . ' telah diverifikasi. Membership Anda kini aktif!',
            'type' => 'success',
            'icon' => 'bi-credit-card-2-front',
            'action_url' => route('member.membership'),
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi. Membership member kini aktif.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $request->validate(['rejection_note' => 'required|string']);

        $payment->update([
            'status' => 'rejected',
            'rejection_note' => $request->rejection_note,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        Notification::create([
            'user_id' => $payment->user_id,
            'title' => 'Pembayaran Ditolak',
            'message' => 'Maaf, pembayaran Anda ditolak. Alasan: ' . $request->rejection_note . '. Silakan upload ulang bukti pembayaran.',
            'type' => 'danger',
            'icon' => 'bi-x-circle',
        ]);

        return back()->with('success', 'Pembayaran telah ditolak.');
    }
}
