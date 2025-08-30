<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->hasRole('admin')) {
                return redirect()->route('dashboard');
            } elseif (Auth::user()->hasRole('accountant')) {
                return redirect()->route('dashboard');
            } elseif (Auth::user()->hasRole('staff')) {
                return redirect()->route('dashboard');
            } elseif (Auth::user()->hasRole('motorpool')) {
                return redirect()->route('motorpool_repairs.index');
            }

            return redirect()->intended('/');
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
