@extends('layouts.panel')

@section('judul', 'Kategori')

@section('konten')
    <x-page-header eyebrow="Pengelolaan koleksi" judul="Kategori"
                   deskripsi="Kelola pengelompokan buku dalam koleksi perpustakaan.">
        <x-slot:actions>
            <x-button :href="route('admin.kategori.create')" icon="plus">Tambah kategori</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-table :empty="$kategori->isEmpty()" empty-judul="Belum ada data"
             empty-deskripsi="Tambahkan kategori pertama untuk mengelompokkan buku."
             empty-icon="tags">
        <table>
            <thead>
                <tr>
                    <th>Nama kategori</th>
                    <th class="num">Jumlah buku</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($kategori as $item)
                    <tr>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td class="num">{{ $item->buku_count }}</td>
                        <td class="num">
                            <div class="aksi">
                                <x-button variant="ghost" size="sm" icon="pencil"
                                          :href="route('admin.kategori.edit', $item)"
                                          aria-label="Ubah kategori {{ $item->nama }}">Ubah</x-button>
                                <x-button variant="secondary" size="sm" icon="trash-2" type="button"
                                          data-bs-toggle="modal" data-bs-target="#hapus-kategori-{{ $item->id }}"
                                          aria-label="Hapus kategori {{ $item->nama }}">Hapus</x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <x-slot:footer>
            {{ $kategori->links('pagination.custom') }}
        </x-slot:footer>
    </x-table>

    @foreach ($kategori as $item)
        <x-modal-konfirmasi :id="'hapus-kategori-'.$item->id"
                            :judul="'Hapus kategori '.$item->nama.'?'"
                            :action="route('admin.kategori.destroy', $item)"
                            method="DELETE" confirm-label="Hapus kategori" tone="danger">
            <p class="modal-teks">Kategori hanya dapat dihapus bila belum memiliki buku.</p>
            <dl class="modal-detail">
                <dt>Nama kategori</dt>
                <dd>{{ $item->nama }}</dd>
                <dt>Jumlah buku</dt>
                <dd>{{ $item->buku_count }} buku</dd>
            </dl>
        </x-modal-konfirmasi>
    @endforeach
@endsection
