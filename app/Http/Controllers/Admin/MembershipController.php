<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPrice;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function prices()
    {
        $prices = MembershipPrice::all();
        return view('admin.memberships.prices', compact('prices'));
    }

    public function updatePrice(Request $request, MembershipPrice $membershipPrice)
    {
        $request->validate([
            'price' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $membershipPrice->update([
            'price' => $request->price,
            'duration_days' => $request->duration_days,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Harga membership berhasil diperbarui.');
    }
}
