<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            switch ($user->role) {

                case 'admin':
                    return redirect()->route('admin.dashboard');

                case 'wali_murid':
                    return redirect()->route('wali.dashboard');

                case 'komite':
                    return redirect()->route('komite.dashboard');

                case 'kepala_sekolah':
                    return redirect()->route('kepala.dashboard');

                default:
                    Auth::logout();

                    return redirect()->route('login')
                        ->with('error', 'Role pengguna tidak dikenali.');
            }
        }

        return back()->withErrors([
            'username' => 'Username atau Password salah.',
        ])->onlyInput('username');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}