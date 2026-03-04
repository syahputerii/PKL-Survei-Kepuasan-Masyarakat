<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class AdminForgotPasswordController extends Controller
{
    public function show()
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        // Kirim link reset untuk broker 'admins'
        $status = Password::broker('admins')->sendResetLink(
            $request->only('email')
        );

        // Demi keamanan: jangan bocorkan apakah email terdaftar atau tidak.
        // Jadi tetap balik dengan pesan umum.
        return back()->with('status', 'link reset password dikirim ke email yang diinputkan tersebut.');
    }
}