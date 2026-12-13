@extends('layouts.siswa')

@section('judul', 'Beranda saya')

@section('konten')
    <x-page-header eyebrow="Ruang siswa" judul="Halo, {{ $siswa->nama }}" 
                   deskripsi="Pantau buku yang Anda pinjam dan ajukan pengembalian saat selesai dibaca.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('siswa.riwayat')" icon="history">Riwayat saya</x-button>
            <x-button :href="route('siswa.pinjam')" icon="book-plus">Pinjam buku</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="stat-grid">
        <x-stat label="Sedang dipinjam" :nilai="$ringkasan['dipinjam']" petunjuk="Buku masih Anda bawa" icon="book-open" utama />
        <x-stat label="Menunggu verifikasi" :nilai="$ringkasan['menunggu']" petunjuk="Serahkan buku ke petugas" icon="hourglass" />
        <x-stat label="Terlambat" :nilai="$ringkasan['terlambat']" petunjuk="Segera kembalikan" icon="calendar-clock" />
        <x-stat label="Selesai" :nilai="$ringkasan['selesai']" petunjuk="Sudah diverifikasi" icon="circle-check" />
        <x-stat label="Total denda" :nilai="$ringkasan['dendaFormat']" petunjuk="Dari pinjaman selesai" icon="banknote" />
    </div>

    <div class="dashboard-grid">
        <x-card title="Pinjaman aktif saya" subtitle="Maksimal 3 buku bersamaan. Ajukan pengembalian bila selesai.">
            @php($aktif = $terbaru->where('status', 'dipinjam'))
            @if ($aktif->isNotEmpty())
                <ul class="due-list">
                    @foreach ($aktif as $item)
                        <li class="due-row">
                            <span class="due-cover" aria-hidden="true">
                                <x-cover :buku="$item->buku" ukuran="kecil" />
                            </span>
                            <span class="due-copy">
                                <strong>{{ $item->buku->judul }}</strong>
                                <span class="cell-sub">{{ $item->buku->penulis }} &middot; {{ $item->tgl_pinjam->format('d/m/Y') }}</span>
                            </span>
                            <span class="due-tanggal mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</span>
                            <x-badge :tone="$item->menungguVerifikasi ? 'gold' : ($item->terlambat ? 'bahaya' : 'peringatan')">
                                {{ $item->menungguVerifikasi ? 'Menunggu verifikasi' : $item->statusLabel }}
                            </x-badge>
                        </li>
                        <li class="due-aksi">
                            @if ($item->menungguVerifikasi)
                                <form method="POST" action="{{ route('siswa.kembali.batal', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button variant="ghost" size="sm" type="submit" icon="undo-2">Batalkan pengajuan</x-button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('siswa.kembali.ajukan', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-button variant="secondary" size="sm" type="submit" icon="package-check">Ajukan pengembalian</x-button>
                                </form>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state icon="book-open" judul="Belum ada data"
                               deskripsi="Anda belum meminjam buku. Mulai dari katalog atau tombol Pinjam buku.">
                    <x-slot:action>
                        <x-button :href="route('siswa.pinjam')" icon="book-plus">Pinjam buku</x-button>
                    </x-slot:action>
                </x-empty-state>
            @endif
        </x-card>

        <x-card title="Cara pinjam dan kembalikan" subtitle="Tiga langkah sederhana di perpustakaan sekolah.">
            <ol class="langkah-list">
                <li class="langkah-row">
                    <span class="langkah-nomor">1</span>
                    <span><strong>Pilih buku</strong><small>Cari di katalog atau halaman Pinjam buku, lalu catat peminjaman.</small></span>
                </li>
                <li class="langkah-row">
                    <span class="langkah-nomor">2</span>
                    <span><strong>Kembalikan tepat waktu</strong><small>Jatuh tempo 7 hari sejak tanggal pinjam. Perpanjang oleh petugas maksimal sekali.</small></span>
                </li>
                <li class="langkah-row">
                    <span class="langkah-nomor">3</span>
                    <span><strong>Ajukan pengembalian</strong><small>Serahkan buku ke petugas. Petugas akan memverifikasi dan menghitung denda bila terlambat.</small></span>
                </li>
            </ol>
        </x-card>
    </div>

    <x-card title="Aktivitas terbaru" subtitle="Lima transaksi pinjaman terakhir Anda.">
        <x-table :empty="$terbaru->isEmpty()" empty-judul="Belum ada data"
                 empty-deskripsi="Belum ada transaksi peminjaman atas nama Anda."
                 empty-icon="history">
            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Status</th>
                        <th class="num">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($terbaru as $item)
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
                            <td>
                                <x-badge :tone="$item->menungguVerifikasi ? 'gold' : ($item->terlambat ? 'bahaya' : ($item->status === 'dikembalikan' ? 'sukses' : 'peringatan'))">
                                    {{ $item->menungguVerifikasi ? 'Menunggu verifikasi' : $item->statusLabel }}
                                </x-badge>
                            </td>
                            <td class="num mono">{{ $item->dendaFormat }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </x-table>
    </x-card>
@endsection
