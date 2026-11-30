<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials['status'] = 'active';

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password tidak valid, atau akun belum aktif.',
                ])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if ($user->role?->name !== 'Superadmin') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun ini tidak memiliki akses Superadmin.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        // LOG DEBUG: LOGIN BERHASIL
        Log::info('LOGIN BERHASIL', [
            'user_id' => Auth::id(),
            'auth_check' => Auth::check(),
            'session_id' => $request->session()->getId(),
        ]);

        return redirect()->intended(
            route('superadmin.dashboard')
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }
}
