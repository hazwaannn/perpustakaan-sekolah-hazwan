@extends('layouts.public')

@section('judul', $buku->judul)

@section('konten')
    <x-button variant="ghost" :href="route('katalog')" icon="arrow-left" class="detail-back">
        Kembali ke katalog
    </x-button>

    <div class="detail-layout">
        <x-cover :buku="$buku" ukuran="detail" />

        <div>
            <p class="eyebrow">Detail koleksi</p>
            <h1 class="detail-title">{{ $buku->judul }}</h1>
            <p class="detail-kode">{{ $buku->kode_buku }} &middot; {{ $buku->kategori->nama }}</p>

            <div class="detail-status">
                @if ($buku->stok === 0)
                    <x-badge tone="netral">Sedang dipinjam semua</x-badge>
                @else
                    <x-badge tone="sukses">{{ $buku->stok }} buku tersedia</x-badge>
                @endif
            </div>

            <div class="detail-rule" aria-hidden="true"></div>

            <dl class="detail-list">
                <dt>Penulis</dt>
                <dd>{{ $buku->penulis }}</dd>
                <dt>Penerbit</dt>
                <dd>{{ $buku->penerbit }}</dd>
                <dt>Tahun terbit</dt>
                <dd>{{ $buku->tahun_terbit }}</dd>
                <dt>Kategori</dt>
                <dd>{{ $buku->kategori->nama }}</dd>
                <dt>Kode buku</dt>
                <dd class="mono">{{ $buku->kode_buku }}</dd>
                <dt>Stok tersedia</dt>
                <dd>{{ $buku->stok }} eksemplar</dd>
            </dl>

            <p class="detail-note">
                Peminjaman maksimal 7 hari dan dilakukan di meja petugas. Stok bertambah setelah buku dikembalikan.
            </p>
        </div>
    </div>

    <section class="card mt-8" aria-labelledby="judul-cerita">
        <div class="card-head">
            <div>
                <h2 id="judul-cerita" class="card-title">Cerita buku</h2>
                <p class="card-sub">Cuplikan kisah yang disiapkan khusus untuk pembaca siswa.</p>
            </div>
            <span class="badge badge--gold"><i class="h-3 w-3" data-lucide="book-open" aria-hidden="true"></i> Khusus siswa</span>
        </div>

        <div class="card-body">
            @if ($bolehBacaCerita)
                @if ($cerita)
                    <p class="text-sm leading-relaxed text-tinta-2">{{ $cerita }}</p>
                    <p class="mt-4 border-t border-garis-lembut pt-4 text-xs text-tinta-4">
                        Cerita ini dapat dibaca oleh anggota siswa yang sudah masuk.
                    </p>
                @else
                    <p class="text-sm text-tinta-3">Belum ada cerita untuk buku ini. Petugas dapat menambahkannya lewat menu Kelola Buku.</p>
                @endif
            @else
                <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <span class="empty-icon"><i data-lucide="lock" aria-hidden="true"></i></span>
                        <div>
                            <h3 class="text-lg font-semibold">Cerita terkunci</h3>
                            @if ($petugasMasuk)
                                <p class="mt-1 max-w-[520px] text-sm text-tinta-3">
                                    Fitur ini khusus anggota siswa. Keluar dari akun petugas, lalu masuk sebagai siswa untuk membacanya.
                                </p>
                            @else
                                <p class="mt-1 max-w-[520px] text-sm text-tinta-3">
                                    Masuk sebagai siswa untuk membaca cerita buku ini.
                                </p>
                            @endif
                        </div>
                    </div>

                    @unless ($petugasMasuk)
                        <x-button variant="secondary" :href="route('login.siswa')" icon="log-in">Masuk sebagai siswa</x-button>
                    @endunless
                </div>
            @endif
        </div>
    </section>
@endsection
