@extends('layouts.panel')

@section('judul', 'Buku')

@section('konten')
    <x-page-header eyebrow="Koleksi" judul="Daftar buku"
                   deskripsi="Kelola data buku, stok, dan sampul koleksi perpustakaan.">
        <x-slot:actions>
            <x-button :href="route('admin.buku.create')" icon="plus">Tambah buku</x-button>
        </x-slot:actions>
    </x-page-header>

    <form class="toolbar" method="GET" action="{{ route('admin.buku.index') }}">
        <input type="text" name="q" value="{{ $cari }}"
               placeholder="Cari kode, judul, atau penulis" aria-label="Pencarian buku">
        <x-button type="submit" icon="search">Cari</x-button>
        @if ($cari !== '')
            <x-button variant="ghost" :href="route('admin.buku.index')" icon="rotate-ccw">Reset</x-button>
        @endif
    </form>

    <x-table :empty="$buku->isEmpty()" empty-judul="Belum ada data"
             empty-deskripsi="Tambahkan buku pertama untuk mulai menyusun katalog."
             empty-icon="library">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th class="num">Stok</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buku as $item)
                    <tr>
                        <td class="mono">{{ $item->kode_buku }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <x-cover :buku="$item" ukuran="kecil" />
                                <span><strong>{{ $item->judul }}</strong></span>
                            </div>
                        </td>
                        <td>{{ $item->kategori->nama }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td class="num">
                            @if ($item->stok === 0)
                                <x-badge tone="netral">Habis</x-badge>
                            @else
                                <span class="mono">{{ $item->stok }}</span>
                            @endif
                        </td>
                        <td class="num">
                            <div class="aksi">
                                <x-button variant="ghost" size="sm" icon="pencil"
                                          :href="route('admin.buku.edit', $item)"
                                          aria-label="Ubah buku {{ $item->judul }}">Ubah</x-button>
                                <x-button variant="secondary" size="sm" icon="trash-2" type="button"
                                          data-bs-toggle="modal" data-bs-target="#hapus-buku-{{ $item->id }}"
                                          aria-label="Hapus buku {{ $item->judul }}">Hapus</x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <x-slot:footer>
            {{ $buku->links('pagination.custom') }}
        </x-slot:footer>
    </x-table>

    @foreach ($buku as $item)
        <x-modal-konfirmasi :id="'hapus-buku-'.$item->id"
                            :judul="'Hapus buku '.$item->judul.'?'"
                            :action="route('admin.buku.destroy', $item)"
                            method="DELETE" confirm-label="Hapus buku" tone="danger">
            <p class="modal-teks">Buku yang sudah memiliki riwayat peminjaman tidak dapat dihapus.</p>
            <dl class="modal-detail">
                <dt>Kode buku</dt>
                <dd class="mono">{{ $item->kode_buku }}</dd>
                <dt>Judul</dt>
                <dd>{{ $item->judul }}</dd>
                <dt>Stok</dt>
                <dd>{{ $item->stok }} eksemplar</dd>
            </dl>
        </x-modal-konfirmasi>
    @endforeach
@endsection
