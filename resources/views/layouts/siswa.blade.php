@extends('layouts.base')

@section('body')
    <div class="panel-shell panel-shell--siswa">
        @include('partials.sidebar-siswa')
        <div class="sidebar-backdrop" data-sidebar-backdrop aria-hidden="true"></div>

        <div class="panel-main">
            @include('partials.topbar-siswa')

            <main id="konten" class="panel-content">
                @yield('konten')
            </main>
        </div>
    </div>
@endsection
