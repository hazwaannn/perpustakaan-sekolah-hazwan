@extends('layouts.siswa')

@section('judul', 'Riwayat saya')

@section('konten')
    <x-page-header eyebrow="Ruang siswa" judul="Riwayat peminjaman saya"
                   deskripsi="Semua buku yang pernah Anda pinjam, lengkap dengan status dan denda.">
        <x-slot:actions>
            <x-button :href="route('siswa.pinjam')" icon="book-plus">Pinjam buku</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card title="Daftar transaksi" subtitle="Saring berdasarkan status atau cari judul buku.">
        <form class="toolbar" method="GET" action="{{ route('siswa.riwayat') }}">
            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari judul buku" aria-label="Cari judul buku">
            <select name="status" class="forminput" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu verifikasi</option>
                <option value="terlambat" @selected($status === 'terlambat')>Terlambat</option>
                <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
            </select>
            <x-button type="submit" icon="search">Terapkan</x-button>
            @if ($cari !== '' || $status)
                <x-button variant="ghost" :href="route('siswa.riwayat')" icon="rotate-ccw">Reset</x-button>
            @endif
        </form>

        <x-table :empty="$peminjaman->isEmpty()" empty-judul="Belum ada data"
                 empty-deskripsi="Tidak ada transaksi yang cocok dengan pencarian atau filter Anda."
                 empty-icon="history">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Tgl kembali</th>
                        <th>Status</th>
                        <th class="num">Denda</th>
                        <th class="num">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjaman as $item)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <x-cover :buku="$item->buku" ukuran="kecil" />
                                    <span>
                                        <strong>{{ $item->buku->judul }}</strong>
                                        <span class="cell-sub mono">{{ $item->buku->kode_buku }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="mono">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                            <td class="mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</td>
                            <td class="mono">{{ $item->tgl_kembali ? $item->tgl_kembali->format('d/m/Y') : '—' }}</td>
                            <td>
                                <x-badge :tone="$item->menungguVerifikasi ? 'gold' : ($item->terlambat ? 'bahaya' : ($item->status === 'dikembalikan' ? 'sukses' : 'peringatan'))">
                                    {{ $item->menungguVerifikasi ? 'Menunggu verifikasi' : $item->statusLabel }}
                                </x-badge>
                            </td>
                            <td class="num mono">{{ $item->dendaFormat }}</td>
                            <td class="num">
                                @if ($item->status === 'dipinjam')
                                    @if ($item->menungguVerifikasi)
                                        <form method="POST" action="{{ route('siswa.kembali.batal', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button variant="ghost" size="sm" type="submit" icon="undo-2">Batal</x-button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('siswa.kembali.ajukan', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <x-button variant="secondary" size="sm" type="submit" icon="package-check">Kembalikan</x-button>
                                        </form>
                                    @endif
                                @else
                                    <span class="cell-sub">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-slot:footer>
                {{ $peminjaman->links('pagination.custom') }}
            </x-slot:footer>
        </x-table>
    </x-card>
@endsection
