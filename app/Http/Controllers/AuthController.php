<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi data
        $request->validate([
            'email' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);
    
        // Cari user berdasarkan email.
        $user = User::where('email', $request->email)->first();
    
        if ($user && Hash::check($request->password, $user->password)) {
            // Login berhasil
            Auth::login($user);
    
            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('dashboardadmin.dashboardadmin');
            } elseif ($user->role === 'user') {
                return redirect()->route('dashboard.dashboard');
            }
        }
    
        // Login gagal
        return back()->with('error', 'Email atau Kata Sandi salah.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}