<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            return match ($role) {
                'super_admin', 'admin' => redirect()->intended('/admin/dashboard'),
                'hod'                  => redirect()->intended('/hod/dashboard'),
                'lecturer'             => redirect()->intended('/lecturer/dashboard'),
                'student'              => redirect()->intended('/student/dashboard'),
                default                => redirect()->intended('/admin/dashboard'),
            };
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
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
