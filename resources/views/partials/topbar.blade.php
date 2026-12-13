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
        <span class="topbar-label">@yield('judul', 'Ruang petugas')</span>
    </div>

    <div class="topbar-right">
        <span class="topbar-tanggal">{{ now()->translatedFormat('d F Y') }}</span>
        <span class="topbar-user">
            <i data-lucide="user-round" aria-hidden="true"></i>
            {{ auth()->user()->name }}
        </span>
    </div>
</div>
