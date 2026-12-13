<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('siswa')->check()) {
            return redirect()->route('siswa.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($kredensial, $request->boolean('ingat'))) {
            $request->session()->regenerate();

            return redirect()->route('admin.peminjaman.index');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->onlyInput('email');
    }

    public function showSiswaLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.peminjaman.index');
        }

        return view('auth.login-siswa');
    }

    public function siswaLogin(Request $request)
    {
        $kredensial = $request->validate([
            'nis' => ['required'],
            'password' => ['required'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $siswa = \App\Models\Anggota::where('nis', $kredensial['nis'])->first();

        if ($siswa && $siswa->status !== 'aktif') {
            return back()
                ->withErrors(['nis' => 'Akun siswa tidak aktif. Hubungi petugas perpustakaan.'])
                ->onlyInput('nis');
        }

        if (Auth::guard('siswa')->attempt([
            'nis' => $kredensial['nis'],
            'password' => $kredensial['password'],
        ], $request->boolean('ingat'))) {
            $request->session()->regenerate();

            return redirect()->route('siswa.dashboard');
        }

        return back()
            ->withErrors(['nis' => 'NIS atau kata sandi salah.'])
            ->onlyInput('nis');
    }

    public function showSiswaRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.peminjaman.index');
        }

        return view('auth.register-siswa');
    }

    public function siswaRegister(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:anggota,nis'],
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'regex:/^08[0-9]{10}$/'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.max' => 'NIS maksimal 20 karakter.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'kelas.required' => 'Kelas wajib diisi.',
            'kelas.max' => 'Kelas maksimal 50 karakter.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan diikuti 10 digit angka.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $siswa = \App\Models\Anggota::create([
            'nis' => $data['nis'],
            'nama' => $data['nama'],
            'kelas' => $data['kelas'],
            'no_hp' => $data['no_hp'],
            'status' => 'aktif',
            'password' => $data['password'],
        ]);

        Auth::guard('siswa')->login($siswa);
        $request->session()->regenerate();

        return redirect()->route('siswa.dashboard')
            ->with('sukses', 'Akun siswa berhasil dibuat. Selamat datang di ruang siswa.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog');
    }

    public function siswaLogout(Request $request)
    {
        Auth::guard('siswa')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('katalog');
    }
}
