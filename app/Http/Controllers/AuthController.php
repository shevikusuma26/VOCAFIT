<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MembershipPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status === 'pending') {
                Auth::logout();
                return redirect()->route('auth.pending');
            }

            if ($user->status === 'inactive') {
                $rejectionNote = $user->rejection_note;
                Auth::logout();
                return redirect()->route('auth.pending')->with('rejection_note', $rejectionNote);
            }

            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->withInput();
    }

    protected function redirectPath(): string
    {
        return match (true) {
            Auth::user()->hasRole('admin') => route('admin.dashboard'),
            Auth::user()->hasRole('coach') => route('coach.dashboard'),
            default => route('member.dashboard'),
        };
    }

    protected function redirectByRole()
    {
        $user = Auth::user();
        if ($user->hasRole('admin')) return redirect()->route('admin.dashboard');
        if ($user->hasRole('coach')) return redirect()->route('coach.dashboard');
        return redirect()->route('member.dashboard');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        $prices = MembershipPrice::where('is_active', true)->get();
        return view('auth.register', compact('prices'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'phone' => 'required|string|max:15',
            'category' => 'required|in:mahasiswa_vokasi,mahasiswa_unesa,dosen_karyawan,umum',
            'gender' => 'required|in:male,female',
            'identity_file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'terms' => 'required|accepted',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'category.required' => 'Kategori pengguna wajib dipilih.',
            'identity_file.required' => 'File identitas wajib diunggah.',
            'identity_file.mimes' => 'File harus berformat JPG, PNG, atau PDF.',
            'identity_file.max' => 'Ukuran file maksimal 2 MB.',
            'terms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        ]);

        $identityPath = $request->file('identity_file')->store('identities', 'public');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'category' => $request->category,
            'gender' => $request->gender,
            'identity_file' => $identityPath,
            'status' => 'pending',
        ]);

        $user->assignRole('member');

        return redirect()->route('auth.pending');
    }

    public function showPending()
    {
        return view('auth.pending');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }
}
