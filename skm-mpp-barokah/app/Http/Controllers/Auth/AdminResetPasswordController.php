<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AdminResetPasswordController extends Controller
{
    public function show(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $email = trim((string) $request->email);

        // Pastikan email benar-benar cocok case-sensitive dengan data admin
        $adminExists = DB::table('admin')
            ->whereRaw('BINARY email = ?', [$email])
            ->exists();

        if (!$adminExists) {
            return back()
                ->withErrors([
                    'email' => 'Email tidak sesuai dengan akun yang terdaftar.'
                ])
                ->withInput($request->only('email'));
        }

        // Opsional tapi sangat disarankan:
        // pastikan token reset juga terkait dengan email yang sama persis
        $tokenRowExists = DB::table('password_reset_tokens')
            ->whereRaw('BINARY email = ?', [$email])
            ->exists();

        if (!$tokenRowExists) {
            return back()
                ->withErrors([
                    'email' => 'Link reset tidak valid atau email tidak sesuai.'
                ])
                ->withInput($request->only('email'));
        }

        $credentials = [
            'email' => $email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'token' => $request->token,
        ];

        $status = Password::broker('admins')->reset(
            $credentials,
            function ($admin, $password) {
                $admin->forceFill([
                    'kata_sandi' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($admin));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login kembali.');
        }

        return back()
            ->withErrors([
                'email' => 'Link reset tidak valid atau sudah kedaluwarsa. Silakan ulangi proses lupa password.'
            ])
            ->withInput($request->only('email'));
    }
}