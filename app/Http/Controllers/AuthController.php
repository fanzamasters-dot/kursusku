<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate(
            [
                'login' => ['required', 'string'],
                'password' => ['required', 'string'],
            ],
            [
                'login.required' => 'Username atau email wajib diisi.',
                'password.required' => 'Password wajib diisi.',
            ]
        );

        // Boleh login dengan email ATAU username
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $remember = $request->boolean('remember'); // checkbox "Ingat saya"

        if (Auth::attempt(
            [$field => $credentials['login'], 'password' => $credentials['password']],
            $remember
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['login' => 'Username/email atau password salah.'])
            ->onlyInput('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate(
            [
                'name' => ['required', 'string', 'min:3', 'max:100'],
                'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
                'email' => ['required', 'email', 'max:120', 'unique:users,email'],
                'password' => ['required', 'confirmed', 'min:8'],
            ],
            [
                'username.unique' => 'Username sudah dipakai.',
                'email.unique' => 'Email sudah terdaftar.',
                'password.confirmed' => 'Konfirmasi password tidak sama.',
                'password.min' => 'Password minimal 8 karakter.',
            ]
        );

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']), // password di-hash
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
