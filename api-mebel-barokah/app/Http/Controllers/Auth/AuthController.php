<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SysUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    /**
     * Proses login — support username ATAU email.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $input = $request->username;

        // Cari user berdasarkan username ATAU email
        $user = SysUser::where(function ($query) use ($input) {
                    $query->where('username', $input)
                          ->orWhere('email', $input);
                })
                ->where('is_active', true)
                ->first();

        // Validasi password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['username' => 'Username/email atau password salah.'])
                ->withInput($request->only('username'));
        }

        // Login manual
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Update last login
        $user->update(['last_login_at' => now()]);

        return $this->redirectByRole();
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Redirect berdasarkan role.
     */
    private function redirectByRole()
    {
        return match(Auth::user()->role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'pelanggan' => redirect('/'),
            default     => redirect('/'),
        };
    }
}
