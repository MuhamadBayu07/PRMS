<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OperatorPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            /** @var User $user */
            $user = Auth::user();

            if (!$user->isActive()) {
                Auth::logout();

                return back()->withErrors([
                    'email' => 'Akun Anda sedang dinonaktifkan. Hubungi Administrator PRMS.',
                ])->onlyInput('email');
            }

            // Perbarui session setelah login berhasil
            $request->session()->regenerate();

            // Admin selalu diarahkan ke Dashboard
            if ($user->isAdmin()) {
                return redirect()->intended('/dashboard');
            }

            // Tentukan halaman pertama yang diizinkan untuk Operator
            $permissions = OperatorPermission::where('is_enabled', true)
                ->pluck('feature')
                ->toArray();

            if (in_array('dashboard', $permissions, true)) {
                return redirect()->route('dashboard');
            }

            if (in_array('reports', $permissions, true)) {
                return redirect()->route('reports.index');
            }

            if (in_array('history', $permissions, true)) {
                return redirect()->route('reports.history');
            }

            // Jika Operator tidak memiliki izin fitur apa pun
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Saat ini akun Anda belum memiliki hak akses fitur. Hubungi Administrator PRMS.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
