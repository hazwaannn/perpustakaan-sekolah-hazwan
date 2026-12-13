@php($siswaSesi = Auth::guard('siswa')->user())

<aside class="sidebar sidebar--siswa" id="sidebar" aria-label="Navigasi siswa">
    <a class="brand" href="{{ route('katalog') }}">
        <x-logo-sekolah />
        <span>
            <span class="brand-name">{{ config('sekolah.nama') }}</span>
            <span class="brand-sub">Ruang siswa</span>
        </span>
    </a>

    <div class="sidebar-profile">
        <span class="sidebar-profile-avatar" aria-hidden="true"><i data-lucide="graduation-cap"></i></span>
        <span>
            <strong>{{ $siswaSesi->nama }}</strong>
            <span class="cell-sub">NIS {{ $siswaSesi->nis }} &middot; {{ $siswaSesi->kelas }}</span>
        </span>
    </div>

    <p class="sidebar-section">Menu siswa</p>
    <nav aria-label="Menu siswa">
        <x-sidebar-link :href="route('siswa.dashboard')" label="Beranda saya"
                        icon="layout-dashboard" :aktif="request()->routeIs('siswa.dashboard')" />
        <x-sidebar-link :href="route('siswa.pinjam')" label="Pinjam buku"
                        icon="book-plus" :aktif="request()->routeIs('siswa.pinjam*')" />
        <x-sidebar-link :href="route('siswa.riwayat')" label="Riwayat saya"
                        icon="history" :aktif="request()->routeIs('siswa.riwayat')" />
    </nav>

    <p class="sidebar-section">Lainnya</p>
    <nav aria-label="Navigasi tambahan siswa">
        <x-sidebar-link :href="route('katalog')" label="Lihat katalog" icon="library" />
    </nav>

    <div class="sidebar-foot">
        <form method="POST" action="{{ route('logout.siswa') }}">
            @csrf
            <button type="submit" class="side-link side-link--keluar">
                <i data-lucide="log-out" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
