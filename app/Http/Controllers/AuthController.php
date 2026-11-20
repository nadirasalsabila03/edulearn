<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Jika admin, langsung masuk dashboard admin
            if ($user->role === 'admin') {
                return redirect()->route('admin');
            }

            // Jika belum memilih kelas, arahkan ke profil
            if ($user->grade === null) {
                return redirect()->route('profil')->with(
                    'warning',
                    'Silakan pilih kelas terlebih dahulu sebelum mulai belajar.'
                );
            }

            // Jika sudah memilih kelas, masuk dashboard
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'grade' => null,
            'role' => 'user',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    // Menyimpan atau mengubah kelas pengguna
    public function updateProfile(Request $request)
    {
        $request->validate([
            'grade' => 'required|in:10,11,12',
        ]);

        $user = Auth::user();

        $user->grade = $request->grade;
        $user->save();

        return redirect()
            ->route('profil')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
