@extends('layouts.auth')

@section('judul', 'Masuk Petugas')

@section('konten')
    <div class="auth-card">
        <p class="eyebrow">Akses petugas</p>
        <h1>Masuk sebagai petugas</h1>
        <p>Kelola katalog, anggota, dan peminjaman dalam satu ruang kerja.</p>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <x-form-field for="email" label="Email" :required="true" class="auth-field">
                <input id="email" name="email" type="email" class="forminput" value="{{ old('email') }}"
                       autofocus autocomplete="username"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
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

            <x-button type="submit" icon="log-in">Masuk</x-button>
        </form>

        <p class="auth-hint">Akun petugas dikelola oleh administrator sekolah. Akun uji: petugas@sekolah.test &middot; password123</p>

        <div class="auth-switch">
            <span>Bukan petugas?</span>
            <a href="{{ route('login.siswa') }}">Masuk sebagai siswa <i data-lucide="arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
@endsection
