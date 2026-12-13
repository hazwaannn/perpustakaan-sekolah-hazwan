<aside class="sidebar" id="sidebar" aria-label="Navigasi petugas">
    <a class="brand" href="{{ route('katalog') }}">
        <x-logo-sekolah />
        <span>
            <span class="brand-name">{{ config('sekolah.nama') }}</span>
            <span class="brand-sub">Ruang petugas</span>
        </span>
    </a>

    <p class="sidebar-section">Menu utama</p>
    <nav aria-label="Menu petugas">
        <x-sidebar-link :href="route('admin.peminjaman.index')" label="Ringkasan & peminjaman"
                        icon="layout-dashboard" :aktif="request()->routeIs('admin.peminjaman*') && request()->query('status') !== 'menunggu'" />
        <x-sidebar-link :href="route('admin.peminjaman.index', ['status' => 'menunggu'])" label="Verifikasi pengembalian"
                        icon="package-check" :aktif="request()->routeIs('admin.peminjaman*') && request()->query('status') === 'menunggu'" />
        <x-sidebar-link :href="route('admin.laporan')" label="Laporan periode"
                        icon="file-text" :aktif="request()->routeIs('admin.laporan')" />
        <x-sidebar-link :href="route('admin.buku.index')" label="Buku"
                        icon="library" :aktif="request()->routeIs('admin.buku*')" />
        <x-sidebar-link :href="route('admin.anggota.index')" label="Anggota"
                        icon="users" :aktif="request()->routeIs('admin.anggota*')" />
        <x-sidebar-link :href="route('admin.kategori.index')" label="Kategori"
                        icon="tags" :aktif="request()->routeIs('admin.kategori*')" />
    </nav>

    <p class="sidebar-section">Lainnya</p>
    <nav aria-label="Menu tambahan">
        <x-sidebar-link :href="route('katalog')" label="Lihat katalog" icon="book-open" />
    </nav>

    <div class="sidebar-foot">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <x-button variant="ghost" size="sm" type="submit" icon="log-out">Keluar</x-button>
        </form>
        <p>Sistem Informasi Perpustakaan</p>
    </div>
</aside>
