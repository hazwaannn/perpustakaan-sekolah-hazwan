@extends('layouts.panel')

@section('judul', 'Laporan Peminjaman')

@section('konten')
    <x-page-header eyebrow="Laporan" judul="Laporan peminjaman per periode"
                   deskripsi="Pilih rentang tanggal pinjam untuk melihat transaksi dan total denda yang siap dicetak.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.peminjaman.index')" icon="arrow-left">Kembali</x-button>
            <x-button variant="primary" type="button" icon="printer" class="no-print" onclick="window.print()">Cetak laporan</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card class="mb-4 no-print" title="Filter periode" subtitle="Rentang tanggal didasarkan pada tanggal pinjam.">
        <form class="toolbar" method="GET" action="{{ route('admin.laporan') }}">
            <label class="filter-label" for="tanggal_awal">Dari</label>
            <input id="tanggal_awal" name="tanggal_awal" type="date" value="{{ $awal }}"
                   aria-label="Tanggal awal laporan"
                   @error('tanggal_awal') aria-invalid="true" aria-describedby="tanggal_awal-error" @enderror>

            <label class="filter-label" for="tanggal_akhir">Sampai</label>
            <input id="tanggal_akhir" name="tanggal_akhir" type="date" value="{{ $akhir }}"
                   aria-label="Tanggal akhir laporan"
                   @error('tanggal_akhir') aria-invalid="true" aria-describedby="tanggal_akhir-error" @enderror>

            <x-button type="submit" icon="search">Tampilkan</x-button>
        </form>

        @error('tanggal_awal')
            <p class="field-error" id="tanggal_awal-error">{{ $message }}</p>
        @enderror
        @error('tanggal_akhir')
            <p class="field-error" id="tanggal_akhir-error">{{ $message }}</p>
        @enderror
    </x-card>

    <div class="laporan-copy">
        <div class="laporan-brand">
            <x-logo-sekolah />
            <span>
                <strong>{{ config('sekolah.perpustakaan') }}</strong>
                <small>{{ config('sekolah.akreditasi') }} &middot; {{ config('sekolah.alamat') }}</small>
            </span>
        </div>
        <p class="eyebrow">Rekap periode</p>
        <h2>{{ \Illuminate\Support\Carbon::parse($awal)->translatedFormat('d F Y') }} —
            {{ \Illuminate\Support\Carbon::parse($akhir)->translatedFormat('d F Y') }}</h2>
    </div>

    <div class="stat-grid">
        <x-stat label="Total transaksi" :nilai="$ringkasan['total']" petunjuk="Peminjaman dalam periode" icon="files" utama />
        <x-stat label="Sedang dipinjam" :nilai="$ringkasan['aktif']" petunjuk="Belum dikembalikan" icon="book-open" />
        <x-stat label="Selesai" :nilai="$ringkasan['selesai']" petunjuk="Sudah dikembalikan" icon="circle-check" />
        <x-stat label="Total denda"
                :nilai="'Rp'.number_format($ringkasan['denda'], 0, ',', '.')"
                petunjuk="Dari buku yang dikembalikan" icon="banknote" />
    </div>

    <x-card title="Rincian peminjaman"
            subtitle="Daftar seluruh transaksi pada rentang tanggal yang dipilih.">
        <x-table :empty="$peminjaman->isEmpty()" empty-judul="Belum ada data"
                 empty-deskripsi="Tidak ada peminjaman pada rentang tanggal ini. Ubah filter periode untuk melihat data lain."
                 empty-icon="calendar-x">
            <table>
                <thead>
                    <tr>
                        <th>Tgl pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Jatuh tempo</th>
                        <th>Tgl kembali</th>
                        <th>Status</th>
                        <th class="num">Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjaman as $item)
                        <tr>
                            <td class="mono">{{ $item->tgl_pinjam->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $item->anggota->nama }}</strong>
                                <span class="cell-sub">{{ $item->anggota->nis }} &middot; {{ $item->anggota->kelas }}</span>
                            </td>
                            <td>
                                <strong>{{ $item->buku->judul }}</strong>
                                <span class="cell-sub mono">{{ $item->buku->kode_buku }}</span>
                            </td>
                            <td class="mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</td>
                            <td class="mono">{{ $item->tgl_kembali ? $item->tgl_kembali->format('d/m/Y') : '—' }}</td>
                            <td>
                                <x-badge :tone="$item->terlambat ? 'bahaya' : ($item->status === 'dikembalikan' ? 'sukses' : 'peringatan')">
                                    {{ $item->statusLabel }}
                                </x-badge>
                            </td>
                            <td class="num mono">{{ $item->dendaFormat }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-slot:footer>
                <p class="laporan-foot">Dicetak dari {{ config('sekolah.perpustakaan') }} pada {{ now()->translatedFormat('d F Y H.i') }}.</p>
            </x-slot:footer>
        </x-table>
    </x-card>
@endsection
