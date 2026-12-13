@extends('layouts.base')

@section('body')
    <div class="auth-shell" @hasSection('auth-variasi') data-auth-variasi="@yield('auth-variasi')"@endif>
        <aside class="auth-aside">
            <a class="brand" href="{{ route('katalog') }}">
                <x-logo-sekolah />
                <span>
                    <span class="brand-name">{{ config('sekolah.nama') }}</span>
                    <span class="brand-sub">Katalog &amp; Peminjaman</span>
                </span>
            </a>

            <figure class="auth-photo">
                <img src="{{ asset('images/perpustakaan.jpg') }}"
                     alt="Ilustrasi rak buku dan ruang baca perpustakaan sekolah">
                <figcaption>Rak buku &amp; ruang baca perpustakaan</figcaption>
            </figure>

            <div>
                <p class="eyebrow eyebrow--terang">@yield('aside-eyebrow', 'Ruang petugas')</p>
                <p class="auth-statement">@yield('aside-statement', 'Katalog, anggota, dan peminjaman dalam satu ruang kerja.')</p>
                <div class="auth-rule" aria-hidden="true"></div>
                <p class="auth-meta">{{ config('sekolah.akreditasi') }}<br>{{ config('sekolah.alamat') }}<br>{{ config('sekolah.jam') }}</p>
            </div>
        </aside>

        <main id="konten" class="auth-main">
            @yield('konten')
        </main>
    </div>
@endsection
