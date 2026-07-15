<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(Request $request)
{
    if ($request->filled('redirect')) {

        session([
            'url.intended' => $request->redirect
        ]);

    }

    return view('auth.login');
}

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // otomatis di-hash karena cast 'hashed'
            'role' => 'user',
            'status' => 'pending',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan.'
            ]);
        }

        if ($user->status == 'pending') {
            return back()->withErrors([
                'email' => 'Akun Anda masih menunggu verifikasi Admin.'
            ]);
        }

        if ($user->status == 'rejected') {
            return back()->withErrors([
                'email' => 'Akun Anda ditolak Admin.'
            ]);
        }

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau Password salah.'
            ]);
        }

        $request->session()->regenerate();

        if (auth()->user()->role == 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
