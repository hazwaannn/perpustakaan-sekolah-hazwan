@extends('layouts.base')

@section('body')
    <div class="panel-shell">
        @include('partials.sidebar')
        <div class="sidebar-backdrop" data-sidebar-backdrop aria-hidden="true"></div>

        <div class="panel-main">
            @include('partials.topbar')

            <main id="konten" class="panel-content">
                @yield('konten')
            </main>
        </div>
    </div>
@endsection
