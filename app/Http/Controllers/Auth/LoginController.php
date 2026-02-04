<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            \Log::debug("Berhasil login sebagai {$user->username} dengan role {$user->role}");

            $redirectUrl = match ($user->role) {
                'admin' => route('admin.dashboard'),
                'kasir' => route('kasir.dashboard.index'),
                'pemilik' => route('pemilik.dashboard'),
                default => '/',
            };

            return response()->json(['redirect' => $redirectUrl]);
        }

        return response()->json(['message' => 'Username atau password salah.'], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
