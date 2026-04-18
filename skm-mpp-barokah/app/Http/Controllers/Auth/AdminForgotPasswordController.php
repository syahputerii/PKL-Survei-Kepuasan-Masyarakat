<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            'email'    => ['required', 'email'],
            'username' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'username.required' => 'Username wajib diisi.',
        ]);

        $email = trim((string) $request->email);
        $username = trim((string) $request->username);

        $admin = DB::table('admin')
            ->whereRaw('BINARY email = ?', [$email])
            ->whereRaw('BINARY username = ?', [$username])
            ->first();

        if (!$admin) {
            return back()
                ->withErrors([
                    'login' => 'Email atau username tidak ditemukan di database.'
                ])
                ->withInput();
        }

        $status = Password::broker('admins')->sendResetLink([
            'email' => $email
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Link reset password berhasil dikirim ke email Anda.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()
                ->withErrors([
                    'login' => 'Permintaan reset terlalu sering. Silakan tunggu beberapa saat sebelum mencoba lagi.'
                ])
                ->withInput();
        }

        if ($status === Password::INVALID_USER) {
            return back()
                ->withErrors([
                    'login' => 'Akun tidak ditemukan.'
                ])
                ->withInput();
        }

        return back()
            ->withErrors([
                'login' => 'Gagal mengirim link reset password. Silakan coba lagi.'
            ])
            ->withInput();
    }
}