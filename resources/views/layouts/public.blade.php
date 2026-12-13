@extends('layouts.base')

@section('body')
    <header class="site-header">
        @include('partials.navbar')
    </header>

    <main id="konten" class="public-main">
        <div class="pl-wrap">
            @yield('konten')
        </div>
    </main>

    <footer class="site-footer">
        <div class="pl-wrap">
            <span>{{ config('sekolah.perpustakaan') }} &middot; {{ config('sekolah.akreditasi') }}</span>
            <span>{{ config('sekolah.alamat') }} &middot; {{ config('sekolah.jam') }}</span>
        </div>
    </footer>
@endsection
