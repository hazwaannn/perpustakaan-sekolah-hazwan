@extends('layouts.public')

@section('judul', 'Katalog Buku')

@section('konten')
    @php($totalJudul = \App\Models\Buku::count())

    <div class="catalog-layout">
        <div class="catalog-main">
            <p class="eyebrow">Koleksi perpustakaan</p>
            <h1 class="catalog-title">Katalog buku.</h1>
            <p class="catalog-lead">Cari berdasarkan judul, penulis, atau kode buku. Saring koleksi menurut kategori yang tersedia.</p>
            <div class="catalog-meta">
                <span><strong>{{ $totalJudul }}</strong> judul terdaftar</span>
                <span>Diperbarui {{ now()->translatedFormat('d F Y') }}</span>
            </div>

            <form class="search-panel" method="GET" action="{{ route('katalog') }}">
                <p class="search-label">Cari di koleksi</p>
                <div class="search-row">
                    <label class="search-field">
                        <i data-lucide="search" aria-hidden="true"></i>
                        <input type="text" name="q" value="{{ $cari }}"
                               placeholder="Judul, penulis, atau kode buku" aria-label="Pencarian buku">
                    </label>
                    <x-button type="submit" icon="arrow-right">Cari</x-button>
                </div>

                <div class="filter-row">
                    <label class="search-label filter-label" for="kategori">Kategori</label>
                    <select id="kategori" name="kategori" class="forminput" aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}" @selected($kategoriId === $item->id)>
                                {{ $item->nama }} ({{ $item->buku_count }})
                            </option>
                        @endforeach
                    </select>
                    @if ($cari !== '' || $kategoriId > 0)
                        <x-button variant="ghost" :href="route('katalog')" icon="rotate-ccw">Reset</x-button>
                    @endif
                </div>
            </form>

            @if ($buku->isNotEmpty())
                <div class="book-grid">
                    @foreach ($buku as $item)
                        <article class="book-card">
                            <x-cover :buku="$item" />
                            <div class="book-card-body">
                                <p class="book-card-kategori">{{ $item->kategori->nama }}</p>
                                <h3>{{ $item->judul }}</h3>
                                <p class="book-card-penulis">{{ $item->penulis }}</p>

                                @if ($item->stok === 0)
                                    <x-badge tone="netral">Sedang dipinjam semua</x-badge>
                                @else
                                    <x-badge tone="sukses">{{ $item->stok }} tersedia</x-badge>
                                @endif

                                <a class="book-card-link" href="{{ route('katalog.show', $item) }}">
                                    Lihat detail <i data-lucide="arrow-right" aria-hidden="true"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="catalog-pagination">
                    {{ $buku->links('pagination.custom') }}
                </div>
            @else
                <x-card>
                    <x-empty-state icon="search" judul="Belum ada data"
                                   deskripsi="Buku tidak ditemukan. Coba kata kunci lain atau pilih kategori yang berbeda.">
                        <x-slot:action>
                            <x-button variant="secondary" :href="route('katalog')" icon="rotate-ccw">Hapus filter</x-button>
                        </x-slot:action>
                    </x-empty-state>
                </x-card>
            @endif
        </div>

        <aside class="catalog-rail" aria-label="Informasi perpustakaan">
            <div class="rail-block">
                <p class="rail-title">Jelajahi kategori</p>
                <ul class="rail-list">
                    <li>
                        <a href="{{ route('katalog') }}" class="{{ $kategoriId === 0 ? 'is-active' : '' }}">
                            <span>Semua kategori</span><span class="jumlah">{{ $totalJudul }}</span>
                        </a>
                    </li>
                    @foreach ($kategori as $item)
                        <li>
                            <a href="{{ route('katalog', array_filter(['q' => $cari, 'kategori' => $item->id])) }}"
                               class="{{ $kategoriId === $item->id ? 'is-active' : '' }}">
                                <span>{{ $item->nama }}</span><span class="jumlah">{{ $item->buku_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="rail-block">
                <p class="rail-title">Jam buka</p>
                <p class="rail-copy">Senin–Jumat · 07.30–15.30</p>
                <p class="rail-copy">Sabtu · 08.00–12.00</p>
            </div>

            <div class="rail-block">
                <p class="rail-title">Lokasi perpustakaan</p>
                <iframe class="aspect-[4/3] w-full rounded-xl border border-asri-garis"
                        src="{{ config('sekolah.peta') }}"
                        title="Peta lokasi {{ config('sekolah.perpustakaan') }}"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                <p class="rail-copy mt-3">{{ config('sekolah.alamat') }}, gedung utama.</p>
                <a class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-hijau hover:underline"
                   href="{{ config('sekolah.peta_link') }}" target="_blank" rel="noopener noreferrer">
                    Buka di Google Maps <i class="h-3.5 w-3.5" data-lucide="external-link" aria-hidden="true"></i>
                </a>
            </div>
        </aside>
    </div>
@endsection
