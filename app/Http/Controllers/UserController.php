<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Menampilkan halaman login
    public function index()
    {
        if (Auth::check()) {
            $role = $this->deteksiRoleDariEmail(Auth::user()->email);
            if ($role) {
                return $this->redirectBerdasarkanRole($role);
            }
        }

        return view('auth.login');
    }

    // Validasi domain email & autentikasi akun
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $email = strtolower(trim($credentials['email']));
        $role  = $this->deteksiRoleDariEmail($email);

        // Tolak jika domain bukan @student, @dosen, atau @admin
        if ($role === null) {
            return back()
                ->withErrors(['email' => 'Email harus menggunakan domain @student, @dosen, atau @admin.'])
                ->onlyInput('email');
        }

        // Cocokkan email & password dengan tabel users (mendukung remember_token)
        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            $request->session()->put('role', $role);

            return $this->redirectBerdasarkanRole($role);
        }

        return back()
            ->withErrors(['email' => 'Email atau password tidak sesuai.'])
            ->onlyInput('email');
    }

    // Ekstrak domain email dan petakan ke role
    public function deteksiRoleDariEmail(string $email): ?string
    {
        $parts = explode('@', strtolower($email));
        if (count($parts) !== 2) {
            return null;
        }

        $domain = $parts[1]; // Contoh: student.upi.edu, dosen.ac.id, admin.siperta.id

        if (str_starts_with($domain, 'student')) {
            return 'mahasiswa';
        }

        if (str_starts_with($domain, 'dosen')) {
            return 'dosen';
        }

        if (str_starts_with($domain, 'admin')) {
            return 'admin';
        }

        return null;
    }

    // Arahkan sesuai peran
    private function redirectBerdasarkanRole(string $role)
    {
        return match ($role) {
            'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
            'dosen'     => redirect()->route('dosen.dashboard'),
            'admin'     => redirect()->route('admin.dashboard'),
            default     => redirect()->route('login'),
        };
    }


    public function profil()
    {
        $role = session('role');
        $table = ['admin' => 'admin', 'dosen' => 'dosen', 'mahasiswa' => 'mahasiswa'][$role] ?? null;
        $profile = $table ? DB::table($table)->where('user_id', Auth::id())->first() : null;
        return view('shared.profil', compact('profile', 'role'));
    }

    // Logout & hapus sesi
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}