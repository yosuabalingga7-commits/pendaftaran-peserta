<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            // Cek role untuk redirect jika sudah login
            if (Auth::user()->role === 'pimpinan') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('admin.registrations.index');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => [
                'required', 'string', 'min:6', 'max:20', 'regex:/^[a-zA-Z0-9_]+$/'
            ],
            'password' => [
                'required', 'string', 'min:8', 'max:255',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/'
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 6 karakter.',
            'username.max' => 'Username maksimal 20 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, dan garis bawah (_).',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.max' => 'Password terlalu panjang.',
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // TAMBAHAN: Redirect berdasarkan role
            if (Auth::user()->role === 'pimpinan') {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Selamat datang, Pimpinan!');
            }

            return redirect()->intended(route('admin.registrations.index'))
                ->with('success', 'Selamat datang kembali, Administrator!');
        }

        throw ValidationException::withMessages([
            'username' => 'Username atau Password yang Anda masukkan salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Anda telah berhasil keluar.');
    }
}