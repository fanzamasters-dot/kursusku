<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    // Form "Lupa password?"
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    // Kirim link reset. Di lokal, email ditulis ke storage/logs/laravel.log (MAIL_MAILER=log)
    public function sendLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with(
                'status',
                'Link reset password sudah dikirim ke email Anda. '
                . '(Mode demo lokal: buka storage/logs/laravel.log untuk melihat link-nya.)'
            );
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['email' => 'Terlalu sering mencoba. Tunggu sebentar lalu coba lagi.']);
        }

        return back()->withErrors(['email' => 'Email tidak terdaftar.'])->onlyInput('email');
    }

    // Form password baru (dibuka dari link reset)
    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate(
            [
                'token' => ['required'],
                'email' => ['required', 'email'],
                'password' => ['required', 'confirmed', 'min:8'],
            ],
            [
                'password.confirmed' => 'Konfirmasi password tidak sama.',
                'password.min' => 'Password minimal 8 karakter.',
            ]
        );

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login.');
        }

        return back()
            ->withErrors(['email' => 'Link reset tidak valid atau sudah kedaluwarsa.'])
            ->onlyInput('email');
    }
}
