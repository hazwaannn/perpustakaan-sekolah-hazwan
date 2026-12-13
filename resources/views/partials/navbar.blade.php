<div class="container header-inner">
    <a class="brand" href="{{ route('katalog') }}">
        <x-logo-sekolah />
        <span>
            <span class="brand-name">{{ config('sekolah.nama') }}</span>
            <span class="brand-sub">Katalog &amp; Peminjaman</span>
        </span>
    </a>

    <nav class="nav" aria-label="Navigasi utama">
        <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog*') ? 'is-active' : '' }}">Katalog</a>

        @auth('web')
            <a href="{{ route('admin.peminjaman.index') }}" class="{{ request()->routeIs('admin.peminjaman*') ? 'is-active' : '' }}">Peminjaman</a>
            <a href="{{ route('admin.buku.index') }}" class="{{ request()->routeIs('admin.buku*') ? 'is-active' : '' }}">Buku</a>
            <a href="{{ route('admin.anggota.index') }}" class="{{ request()->routeIs('admin.anggota*') ? 'is-active' : '' }}">Anggota</a>
            <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                @csrf
                <x-button variant="ghost" size="sm" type="submit" icon="log-out">Keluar petugas</x-button>
            </form>
        @elseauth('siswa')
            <a href="{{ route('siswa.dashboard') }}" class="{{ request()->routeIs('siswa.dashboard') ? 'is-active' : '' }}">Beranda saya</a>
            <a href="{{ route('siswa.pinjam') }}" class="{{ request()->routeIs('siswa.pinjam*') ? 'is-active' : '' }}">Pinjam buku</a>
            <a href="{{ route('siswa.riwayat') }}" class="{{ request()->routeIs('siswa.riwayat') ? 'is-active' : '' }}">Riwayat saya</a>
            <form action="{{ route('logout.siswa') }}" method="POST" class="inline-flex">
                @csrf
                <x-button variant="ghost" size="sm" type="submit" icon="log-out">Keluar siswa</x-button>
            </form>
        @else
            <a href="{{ route('login') }}" class="{{ request()->routeIs(['login', 'login.siswa*']) ? 'is-active' : '' }}">Login</a>
            <a href="{{ route('register.siswa') }}" class="{{ request()->routeIs('register.siswa*') ? 'is-active' : '' }}">Register</a>
        @endauth
    </nav>
</div>
