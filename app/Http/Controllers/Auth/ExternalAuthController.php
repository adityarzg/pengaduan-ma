<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExternalAuthController extends Controller
{
    public function register(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            \Illuminate\Support\Facades\Log::info('Registering external user', ['email' => $validated['email']]);

            $user = \App\Models\User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'type'     => 'external',
                'role'     => 'pelapor',   // pastikan role selalu pelapor
            ]);

            \Illuminate\Support\Facades\Log::info('External user created', ['id' => $user->id]);

            \Illuminate\Support\Facades\Auth::login($user);

            return redirect()->route('pelapor.dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Registration failed', ['error' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan saat mendaftar: ' . $e->getMessage())->withInput();
        }
    }

    public function login(\Illuminate\Http\Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (\Illuminate\Support\Facades\Auth::attempt(array_merge($credentials, ['type' => 'external']))) {
            $request->session()->regenerate();
            // Selalu arahkan pelapor ke dashboard mereka sendiri
            return redirect()->route('pelapor.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah, atau Anda bukan pengguna eksternal.',
        ])->withInput($request->only('email'));
    }

    public function logout(\Illuminate\Http\Request $request)
    {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Pelapor kembali ke halaman login external
        return redirect()->route('login.external');
    }
}
