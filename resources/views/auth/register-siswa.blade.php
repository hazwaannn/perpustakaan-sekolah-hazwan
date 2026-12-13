@extends('layouts.auth')

@section('judul', 'Daftar Siswa')

@section('auth-variasi', 'siswa')
@section('aside-eyebrow', 'Ruang siswa')
@section('aside-statement', 'Daftar sekali, lalu pinjam buku dan pantau jatuh tempo dari halaman siswa.')

@section('konten')
    <div class="auth-card">
        <p class="eyebrow">Akses siswa</p>
        <h1>Buat akun siswa</h1>
        <p>Isi data sesuai kartu anggota. NIS yang sudah terdaftar tidak dapat dipakai lagi.</p>

        <form method="POST" action="{{ route('register.siswa.post') }}">
            @csrf

            <x-form-field for="nis" label="NIS" :required="true" class="auth-field">
                <input id="nis" name="nis" type="text" class="forminput" value="{{ old('nis') }}"
                       inputmode="numeric" maxlength="20" autofocus autocomplete="username"
                       placeholder="Contoh: 2026009"
                       @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror>
            </x-form-field>

            <x-form-field for="nama" label="Nama lengkap" :required="true" class="auth-field">
                <input id="nama" name="nama" type="text" class="forminput" value="{{ old('nama') }}"
                       autocomplete="name" maxlength="100"
                       @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
            </x-form-field>

            <x-form-field for="kelas" label="Kelas" :required="true" class="auth-field">
                <input id="kelas" name="kelas" type="text" class="forminput" value="{{ old('kelas') }}"
                       maxlength="50" placeholder="Contoh: VII A"
                       @error('kelas') aria-invalid="true" aria-describedby="kelas-error" @enderror>
            </x-form-field>

            <x-form-field for="no_hp" label="Nomor HP" :required="true"
                          help="Diawali 08 dan diikuti 10 digit angka." class="auth-field">
                <input id="no_hp" name="no_hp" type="text" class="forminput" value="{{ old('no_hp') }}"
                       inputmode="numeric" maxlength="12" pattern="08[0-9]{10}"
                       autocomplete="tel"
                       @error('no_hp') aria-invalid="true" aria-describedby="no_hp-error" @enderror>
            </x-form-field>

            <x-form-field for="password" label="Kata sandi" :required="true" help="Minimal 8 karakter." class="auth-field">
                <input id="password" name="password" type="password" class="forminput"
                       autocomplete="new-password"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            </x-form-field>

            <x-form-field for="password_confirmation" label="Konfirmasi kata sandi" :required="true" class="auth-field">
                <input id="password_confirmation" name="password_confirmation" type="password" class="forminput"
                       autocomplete="new-password">
            </x-form-field>

            <x-button type="submit" icon="user-plus">Buat akun siswa</x-button>
        </form>

        <div class="auth-switch">
            <span>Sudah punya akun?</span>
            <a href="{{ route('login.siswa') }}">Masuk sebagai siswa <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>

        <div class="auth-switch">
            <span>Petugas perpustakaan?</span>
            <a href="{{ route('login') }}">Masuk sebagai petugas <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
@endsection
