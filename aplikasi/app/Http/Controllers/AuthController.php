<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate(['password' => 'required|string']);
        $expected = (string) config('flashcard.admin_password');

        if ($expected === '') {
            return back()->withErrors(['password' => 'ADMIN_PASSWORD belum diisi di file .env']);
        }

        if (! hash_equals($expected, $request->input('password'))) {
            return back()->withErrors(['password' => 'Kata sandi salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
