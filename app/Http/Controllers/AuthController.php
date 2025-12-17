<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'user_type' => 'required|in:dosen,mahasiswa',
        ]);

        $email = $request->email;
        $password = $request->password;
        $userType = $request->user_type;
        $remember = $request->has('remember');
        
        if (Auth::attempt(['email' => $email, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            
            $user = auth()->user();
            
            // Check if selected user type matches the user's actual role
            if ($user->role !== $userType) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini tidak memiliki akses sebagai ' . ($userType === 'dosen' ? 'Dosen' : 'Mahasiswa'),
                ])->withInput();
            }
            
            if ($user->role == 'dosen') {
                return redirect()->route('dosen.dashboard');
            } else {
                return redirect()->route('mahasiswa.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}

