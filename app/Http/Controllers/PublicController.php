<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\GymClass;
use App\Models\MembershipPrice;
use App\Models\Update;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $membershipPrices = MembershipPrice::where('is_active', true)->get();
        $classes = GymClass::where('status', 'active')
            ->where('schedule_date', '>=', now()->toDateString())
            ->with('coach')
            ->orderBy('schedule_date')
            ->take(6)
            ->get();
        $latestUpdates = Update::published()->orderBy('is_pinned', 'desc')->latest()->take(3)->get();
        return view('public.home', compact('membershipPrices', 'classes', 'latestUpdates'));
    }

    public function about()
    {
        $equipments = Equipment::orderBy('category')->get();
        return view('public.about', compact('equipments'));
    }

    public function membership()
    {
        $prices = MembershipPrice::where('is_active', true)->get();
        return view('public.membership', compact('prices'));
    }

    public function fasilitas()
    {
        $equipments = Equipment::orderBy('category')->get();
        $categories = $equipments->pluck('category')->unique();
        return view('public.fasilitas', compact('equipments', 'categories'));
    }

    public function kelas()
    {
        $classes = GymClass::where('status', 'active')
            ->where('schedule_date', '>=', now()->toDateString())
            ->with('coach')
            ->orderBy('schedule_date')
            ->orderBy('schedule_time')
            ->get();
        return view('public.kelas', compact('classes'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'phone'   => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        return back()->with('success', 'Pesan Anda telah terkirim! Tim VOCAFIT akan menghubungi Anda melalui WhatsApp atau email dalam 1x24 jam.');
    }

    public function update()
    {
        $updates = Update::published()
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(9);
        $pinnedUpdate = Update::published()->where('is_pinned', true)->latest()->first();
        $categories = Update::published()->pluck('category')->unique();
        return view('public.update', compact('updates', 'pinnedUpdate', 'categories'));
    }

    public function updateShow($slug)
    {
        $article = Update::where('slug', $slug)->where('status', 'published')->firstOrFail();
        $relatedArticles = Update::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->latest()
            ->take(3)
            ->get();
        return view('public.update-show', compact('article', 'relatedArticles'));
    }
}
