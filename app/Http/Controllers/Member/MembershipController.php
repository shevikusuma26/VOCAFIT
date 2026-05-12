<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\MembershipPrice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MembershipController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeMembership = $user->getActiveMembership();
        $prices = MembershipPrice::where('is_active', true)->get();
        $userPrice = MembershipPrice::where('category', $user->category)->first();
        $payments = $user->payments()->with('membershipPrice')->latest()->get();
        $memberships = $user->memberships()->with('payment')->latest()->get();

        return view('member.membership', compact('user', 'activeMembership', 'prices', 'userPrice', 'payments', 'memberships'));
    }

    public function purchase(Request $request)
    {
        $user = Auth::user();

        if ($user->hasActiveMembership()) {
            return back()->with('error', 'Anda masih memiliki membership aktif.');
        }

        $price = MembershipPrice::where('category', $user->category)->where('is_active', true)->first();

        if (!$price) {
            return back()->with('error', 'Harga membership tidak ditemukan untuk kategori Anda.');
        }

        $request->validate([
            'proof_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'proof_file.required' => 'Bukti pembayaran wajib diunggah.',
            'proof_file.mimes' => 'File harus berformat JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $proofPath = $request->file('proof_file')->store('proofs', 'public');

        // Create membership (inactive until payment verified)
        $membership = Membership::create([
            'user_id' => $user->id,
            'membership_price_id' => $price->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays($price->duration_days)->toDateString(),
            'status' => 'inactive',
            'price_paid' => $price->price,
        ]);

        // Create payment
        Payment::create([
            'user_id' => $user->id,
            'membership_id' => $membership->id,
            'membership_price_id' => $price->id,
            'amount' => $price->price,
            'proof_file' => $proofPath,
            'status' => 'pending',
            'payment_method' => 'transfer',
        ]);

        return back()->with('success', 'Pembayaran berhasil disubmit! Silakan tunggu verifikasi admin dalam 1x24 jam.');
    }
}
