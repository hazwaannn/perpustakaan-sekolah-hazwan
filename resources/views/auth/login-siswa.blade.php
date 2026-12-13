@extends('layouts.auth')

@section('judul', 'Masuk Siswa')

@section('auth-variasi', 'siswa')
@section('aside-eyebrow', 'Ruang siswa')
@section('aside-statement', 'Pinjam buku, pantau jatuh tempo, dan ajukan pengembalian tanpa harus ke meja petugas.')

@section('konten')
    <div class="auth-card">
        <p class="eyebrow">Akses siswa</p>
        <h1>Masuk sebagai siswa</h1>
        <p>Gunakan NIS dan kata sandi yang diberikan petugas perpustakaan.</p>

        <form method="POST" action="{{ route('login.siswa.post') }}">
            @csrf

            <x-form-field for="nis" label="NIS" :required="true" class="auth-field">
                <input id="nis" name="nis" type="text" class="forminput" value="{{ old('nis') }}"
                       inputmode="numeric" maxlength="20" autofocus autocomplete="username"
                       placeholder="Contoh: 2026001"
                       @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror>
            </x-form-field>

            <x-form-field for="password" label="Kata sandi" :required="true" class="auth-field">
                <input id="password" name="password" type="password" class="forminput"
                       autocomplete="current-password"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            </x-form-field>

            <label class="auth-check" for="ingat">
                <input id="ingat" name="ingat" type="checkbox" value="1">
                Ingat saya di perangkat ini
            </label>

            <x-button type="submit" icon="log-in">Masuk sebagai siswa</x-button>
        </form>

        <p class="auth-hint">Akun uji: NIS 2026001 &middot; password123</p>

        <div class="auth-switch">
            <span>Belum punya akun?</span>
            <a href="{{ route('register.siswa') }}">Daftar siswa <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>

        <div class="auth-switch">
            <span>Petugas perpustakaan?</span>
            <a href="{{ route('login') }}">Masuk sebagai petugas <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
@endsection
