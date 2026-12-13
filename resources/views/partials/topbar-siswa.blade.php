@php($siswaSesi = Auth::guard('siswa')->user())

<div class="topbar">
    <div class="topbar-left">
        <x-button variant="secondary" size="sm" class="menu-toggle" data-sidebar-toggle
                  aria-label="Buka menu navigasi">
            <i data-lucide="menu" aria-hidden="true"></i>
        </x-button>
        <span class="topbar-brand">
            <x-logo-sekolah />
            <span>{{ config('sekolah.nama_pendek') }}</span>
        </span>
        <span class="topbar-label">@yield('judul', 'Ruang siswa')</span>
    </div>

    <div class="topbar-right">
        <span class="topbar-tanggal">{{ now()->translatedFormat('d F Y') }}</span>
        <span class="topbar-user topbar-user--siswa">
            <i data-lucide="graduation-cap" aria-hidden="true"></i>
            {{ $siswaSesi->nama }}
        </span>
    </div>
</div>
