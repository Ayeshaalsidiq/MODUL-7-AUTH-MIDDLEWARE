<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/admin/dashboard');
        }

        if (Auth::guard('penjual')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/penjual/dashboard');
        }

        if (Auth::guard('pembeli')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/pembeli/dashboard');
        }

        return back()->withErrors([
            'email' => 'Akun tidak ditemukan atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) Auth::guard('admin')->logout();
        elseif (Auth::guard('penjual')->check()) Auth::guard('penjual')->logout();
        elseif (Auth::guard('pembeli')->check()) Auth::guard('pembeli')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
