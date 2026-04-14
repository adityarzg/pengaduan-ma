<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternalAuthController extends Controller
{
    /** Tampilkan halaman login internal */
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->role, ['super-admin', 'admin', 'staff'])) {
                return redirect()->route('helpdesk.dashboard');
            }
        }
        return view('auth.login-internal');
    }

    /** Proses login admin / petugas */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Hanya izinkan user dengan type = internal
        $attempt = Auth::attempt(array_merge($credentials, ['type' => 'internal']));

        if ($attempt) {
            $user = Auth::user();

            // Pastikan role-nya super-admin, admin, atau staff
            if (!in_array($user->role, ['super-admin', 'admin', 'staff'])) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini tidak memiliki akses ke panel admin.',
                ])->withInput($request->only('email'));
            }

            // Pastikan akun aktif
            if (isset($user->is_active) && !$user->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan. Hubungi Super Admin.',
                ])->withInput($request->only('email'));
            }

            $request->session()->regenerate();

            // Arahkan ke halaman yang diminta, atau helpdesk dashboard
            return redirect()->intended(route('helpdesk.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak valid.',
        ])->withInput($request->only('email'));
    }

    /** Logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.internal');
    }
}
