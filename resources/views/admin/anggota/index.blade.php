@extends('layouts.panel')

@section('judul', 'Anggota')

@section('konten')
    <x-page-header eyebrow="Keanggotaan" judul="Data anggota"
                   deskripsi="Kelola data siswa sebagai anggota perpustakaan.">
        <x-slot:actions>
            <x-button :href="route('admin.anggota.create')" icon="plus">Tambah anggota</x-button>
        </x-slot:actions>
    </x-page-header>

    <form class="toolbar" method="GET" action="{{ route('admin.anggota.index') }}">
        <input type="text" name="q" value="{{ $cari }}"
               placeholder="Cari nama, NIS, atau kelas" aria-label="Pencarian anggota">
        <x-button type="submit" icon="search">Cari</x-button>
        @if ($cari !== '')
            <x-button variant="ghost" :href="route('admin.anggota.index')" icon="rotate-ccw">Reset</x-button>
        @endif
    </form>

    <x-table :empty="$anggota->isEmpty()" empty-judul="Belum ada data"
             empty-deskripsi="Tambahkan anggota pertama untuk mencatat peminjaman."
             empty-icon="users">
        <table>
            <thead>
                <tr>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>No. HP</th>
                    <th>Status</th>
                    <th class="num">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($anggota as $item)
                    <tr>
                        <td class="mono">{{ $item->nis }}</td>
                        <td><strong>{{ $item->nama }}</strong></td>
                        <td>{{ $item->kelas }}</td>
                        <td class="mono">{{ $item->no_hp }}</td>
                        <td>
                            <x-badge :tone="$item->status === 'aktif' ? 'sukses' : 'netral'">
                                {{ ucfirst($item->status) }}
                            </x-badge>
                        </td>
                        <td class="num">
                            <div class="aksi">
                                <x-button variant="ghost" size="sm" icon="pencil"
                                          :href="route('admin.anggota.edit', $item)"
                                          aria-label="Ubah anggota {{ $item->nama }}">Ubah</x-button>
                                <x-button variant="secondary" size="sm" icon="trash-2" type="button"
                                          data-bs-toggle="modal" data-bs-target="#hapus-anggota-{{ $item->id }}"
                                          aria-label="Hapus anggota {{ $item->nama }}">Hapus</x-button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <x-slot:footer>
            {{ $anggota->links('pagination.custom') }}
        </x-slot:footer>
    </x-table>

    @foreach ($anggota as $item)
        <x-modal-konfirmasi :id="'hapus-anggota-'.$item->id"
                            :judul="'Hapus anggota '.$item->nama.'?'"
                            :action="route('admin.anggota.destroy', $item)"
                            method="DELETE" confirm-label="Hapus anggota" tone="danger">
            <p class="modal-teks">Anggota yang memiliki riwayat peminjaman tidak dapat dihapus.</p>
            <dl class="modal-detail">
                <dt>NIS</dt>
                <dd class="mono">{{ $item->nis }}</dd>
                <dt>Nama</dt>
                <dd>{{ $item->nama }}</dd>
                <dt>Kelas</dt>
                <dd>{{ $item->kelas }}</dd>
            </dl>
        </x-modal-konfirmasi>
    @endforeach
@endsection
