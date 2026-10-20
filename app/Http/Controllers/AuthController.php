<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function index()
    {
        return view('guest.auth');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Jika username dan password sama -> Dashboard Admin
        if ($request->username === $request->password) {
            return redirect()->route('dashboard');
        }

        // Jika salah -> kembali ke Login dengan alert
        return redirect()->route('login')->with('error', 'Username atau password salah!');
    }
}