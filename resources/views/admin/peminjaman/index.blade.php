@extends('layouts.panel')

@section('judul', 'Ringkasan & Peminjaman')

@section('konten')
    @php
        $hariIni = today()->toDateString();
        $totalJudul = \App\Models\Buku::count();
        $anggotaAktif = \App\Models\Anggota::where('status', 'aktif')->count();
        $statAktif = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
        $statTerlambat = \App\Models\Peminjaman::where('status', 'dipinjam')
            ->whereDate('tgl_jatuh_tempo', '<', $hariIni)
            ->count();
        $statMenunggu = \App\Models\Peminjaman::where('status', 'dipinjam')
            ->whereNotNull('tgl_diajukan_kembali')
            ->count();
        $dendaBulanIni = \App\Models\Peminjaman::where('status', 'dikembalikan')
            ->whereBetween('tgl_kembali', [
                today()->startOfMonth()->toDateString(),
                today()->endOfMonth()->toDateString(),
            ])
            ->sum('denda');

        $terbaru = \App\Models\Peminjaman::with(['anggota', 'buku'])
            ->orderByDesc('tgl_pinjam')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $populer = \App\Models\Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->orderBy('judul')
            ->limit(5)
            ->get();
    @endphp

    <x-page-header eyebrow="Ruang petugas" judul="Ringkasan & peminjaman"
                   deskripsi="Pantau buku yang sedang dipinjam, jatuh tempo, dan seluruh riwayat pengembalian.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.laporan')" icon="file-text">Laporan periode</x-button>
            <x-button :href="route('admin.peminjaman.create')" icon="plus">Catat peminjaman</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="stat-grid">
        <x-stat label="Total judul buku" :nilai="$totalJudul" petunjuk="Seluruh koleksi" icon="library" utama />
        <x-stat label="Anggota aktif" :nilai="$anggotaAktif" petunjuk="Dapat meminjam" icon="users" />
        <x-stat label="Sedang dipinjam" :nilai="$statAktif" petunjuk="Pinjaman aktif" icon="book-open" />
        <x-stat label="Terlambat" :nilai="$statTerlambat" petunjuk="Perlu ditindaklanjuti" icon="calendar-clock" />
        <x-stat label="Total denda bulan ini"
                :nilai="'Rp'.number_format($dendaBulanIni, 0, ',', '.')"
                petunjuk="Dari pengembalian bulan ini" icon="banknote" />
    </div>

    <div class="dashboard-grid">
        <x-card title="5 peminjaman terbaru" subtitle="Transaksi terakhir berdasarkan tanggal pinjam.">
            @if ($terbaru->isNotEmpty())
                <ul class="due-list">
                    @foreach ($terbaru as $item)
                        <li class="due-row">
                            <span class="due-cover" aria-hidden="true">
                                <x-cover :buku="$item->buku" ukuran="kecil" />
                            </span>
                            <span class="due-copy">
                                <strong>{{ $item->buku->judul }}</strong>
                                <span class="cell-sub">{{ $item->anggota->nama }} &middot; {{ $item->tgl_pinjam->format('d/m/Y') }}</span>
                            </span>
                            <span class="due-tanggal mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</span>
                            <x-badge :tone="$item->terlambat ? 'bahaya' : ($item->status === 'dikembalikan' ? 'sukses' : 'peringatan')">
                                {{ $item->statusLabel }}
                            </x-badge>
                        </li>
                    @endforeach
                </ul>
            @else
                <x-empty-state icon="calendar-check" judul="Belum ada data"
                               deskripsi="Belum ada peminjaman yang dicatat." />
            @endif
        </x-card>

        <x-card title="5 buku paling sering dipinjam" subtitle="Diurutkan dari jumlah transaksi peminjaman.">
            @if ($populer->isNotEmpty() && $populer->first()->peminjaman_count > 0)
                <ol class="rank-list">
                    @foreach ($populer as $item)
                        <li class="rank-row">
                            <span class="rank-number">{{ $loop->iteration }}</span>
                            <span class="rank-cover" aria-hidden="true">
                                <x-cover :buku="$item" ukuran="kecil" />
                            </span>
                            <span class="rank-copy">
                                <strong>{{ $item->judul }}</strong>
                                <span class="cell-sub">{{ $item->penulis }}</span>
                            </span>
                            <span class="rank-total mono">{{ $item->peminjaman_count }} pinjam</span>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-empty-state icon="bar-chart-3" judul="Belum ada data"
                               deskripsi="Belum ada buku yang pernah dipinjam." />
            @endif
        </x-card>
    </div>

    @if ($statMenunggu > 0)
        <div class="verifikasi-alert" role="status">
            <span class="verifikasi-alert-icon" aria-hidden="true"><i data-lucide="package-check"></i></span>
            <span>
                <strong>{{ $statMenunggu }} pengembalian menunggu verifikasi.</strong>
                Periksa buku yang diserahkan siswa, lalu konfirmasi untuk menghitung denda dan mengembalikan stok.
            </span>
            <x-button variant="secondary" size="sm" :href="route('admin.peminjaman.index', ['status' => 'menunggu'])"
                      icon="arrow-right">Periksa</x-button>
        </div>
    @endif

    <x-card title="Riwayat peminjaman" subtitle="Cari anggota atau saring berdasarkan status.">
        <form class="toolbar" method="GET" action="{{ route('admin.peminjaman.index') }}">
            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama anggota" aria-label="Cari nama anggota">
            <select name="status" class="forminput" aria-label="Filter status">
                <option value="">Semua status</option>
                <option value="dipinjam" @selected($status === 'dipinjam')>Dipinjam</option>
                <option value="menunggu" @selected($status === 'menunggu')>Menunggu verifikasi</option>
                <option value="terlambat" @selected($status === 'terlambat')>Terlambat</option>
                <option value="dikembalikan" @selected($status === 'dikembalikan')>Dikembalikan</option>
            </select>
            <x-button type="submit" icon="search">Terapkan</x-button>
            @if ($cari !== '' || $status)
                <x-button variant="ghost" :href="route('admin.peminjaman.index')" icon="rotate-ccw">Reset</x-button>
            @endif
        </form>

        <x-table :empty="$peminjaman->isEmpty()" empty-judul="Belum ada data"
                 empty-deskripsi="Peminjaman yang dicatat akan muncul di sini, lengkap dengan jatuh tempo dan dendanya."
                 empty-icon="history">
            <table>
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tgl pinjam</th>
                        <th>Jatuh tempo</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th class="num">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($peminjaman as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->anggota->nama }}</strong>
                                <span class="cell-sub">{{ $item->anggota->nis }} &middot; {{ $item->anggota->kelas }}</span>
                            </td>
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
                            <td class="mono">
                                {{ $item->dendaFormat }}
                                @if ($item->status === 'dipinjam')
                                    <span class="cell-sub">Dihitung saat pengembalian</span>
                                @endif
                            </td>
                            <td class="num">
                                @if ($item->status === 'dipinjam')
                                    <div class="aksi">
                                        @if ($item->menungguVerifikasi)
                                            <x-button size="sm" type="button" icon="package-check"
                                                      data-bs-toggle="modal" data-bs-target="#verifikasi-{{ $item->id }}"
                                                      aria-label="Verifikasi pengembalian buku {{ $item->buku->judul }}">
                                                Verifikasi
                                            </x-button>
                                        @else
                                            @if ($item->bisaDiperpanjang)
                                                <x-button variant="ghost" size="sm" type="button" icon="calendar-plus"
                                                          data-bs-toggle="modal" data-bs-target="#perpanjang-{{ $item->id }}"
                                                          aria-label="Perpanjang buku {{ $item->buku->judul }}">
                                                    Perpanjang
                                                </x-button>
                                            @elseif ($item->terlambat)
                                                <span class="cell-sub">Terlambat</span>
                                            @elseif ($item->sudahDiperpanjang)
                                                <span class="cell-sub">Sudah diperpanjang</span>
                                            @endif
                                            <x-button variant="secondary" size="sm" type="button" icon="undo-2"
                                                      data-bs-toggle="modal" data-bs-target="#kembalikan-{{ $item->id }}"
                                                      aria-label="Kembalikan buku {{ $item->buku->judul }}">
                                                Kembalikan
                                            </x-button>
                                        @endif
                                    </div>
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

    @foreach ($peminjaman as $item)
        @if ($item->status === 'dipinjam')
            @php
                $hariTerlambat = max(0, (int) $item->tgl_jatuh_tempo->diffInDays(today(), false));
                $estimasiDenda = $hariTerlambat * 1000;
            @endphp

            <x-modal-konfirmasi :id="'kembalikan-'.$item->id"
                                judul="Kembalikan buku ini?"
                                :action="route('admin.peminjaman.kembali', $item)"
                                method="PATCH" confirm-label="Ya, kembalikan" tone="primary" icon="undo-2">
                <p class="modal-teks">
                    Buku akan kembali masuk stok dan tanggal pengembalian dicatat hari ini ({{ now()->translatedFormat('d F Y') }}).
                    Periksa estimasi denda berikut sebelum melanjutkan.
                </p>

                <div class="modal-buku mt-3">
                    <x-cover :buku="$item->buku" ukuran="kecil" />
                    <span>
                        <small>Buku yang dikembalikan</small>
                        <strong>{{ $item->buku->judul }}</strong>
                    </span>
                </div>

                <dl class="modal-detail mt-3">
                    <dt>Anggota</dt>
                    <dd>{{ $item->anggota->nama }} &middot; {{ $item->anggota->kelas }}</dd>
                    <dt>Kode buku</dt>
                    <dd class="mono">{{ $item->buku->kode_buku }}</dd>
                </dl>

                <div class="denda-box">
                    <div class="denda-row">
                        <span>Jatuh tempo</span>
                        <span class="mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</span>
                    </div>
                    <div class="denda-row">
                        <span>Keterlambatan</span>
                        <span>{{ $hariTerlambat }} hari</span>
                    </div>
                    <div class="denda-row">
                        <span>Tarif denda</span>
                        <span>Rp1.000 per hari</span>
                    </div>
                    <div class="denda-total">
                        <span>Estimasi denda</span>
                        <strong>{{ 'Rp'.number_format($estimasiDenda, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <p class="modal-teks mt-3">
                    Denda final dihitung sistem saat tombol konfirmasi ditekan. Tidak ada denda bila dikembalikan tepat waktu.
                </p>
            </x-modal-konfirmasi>

            @if ($item->menungguVerifikasi)
                <x-modal-konfirmasi :id="'verifikasi-'.$item->id"
                                    judul="Verifikasi pengembalian?"
                                    :action="route('admin.peminjaman.verifikasi', $item)"
                                    method="PATCH" confirm-label="Ya, verifikasi" tone="primary" icon="package-check">
                    <p class="modal-teks">
                        Pastikan buku fisik sudah diterima dari siswa. Sistem akan mencatat tanggal kembali hari ini,
                        mengembalikan stok, dan menghitung denda otomatis.
                    </p>

                    <div class="modal-buku mt-3">
                        <x-cover :buku="$item->buku" ukuran="kecil" />
                        <span>
                            <small>Buku yang diserahkan</small>
                            <strong>{{ $item->buku->judul }}</strong>
                        </span>
                    </div>

                    <dl class="modal-detail mt-3">
                        <dt>Anggota</dt>
                        <dd>{{ $item->anggota->nama }} &middot; {{ $item->anggota->kelas }}</dd>
                        <dt>Diajukan siswa</dt>
                        <dd class="mono">{{ $item->tgl_diajukan_kembali->format('d/m/Y') }}</dd>
                        <dt>Jatuh tempo</dt>
                        <dd class="mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</dd>
                        <dt>Estimasi denda</dt>
                        <dd>{{ 'Rp'.number_format($estimasiDenda, 0, ',', '.') }} ({{ $hariTerlambat }} hari)</dd>
                    </dl>
                </x-modal-konfirmasi>
            @endif

            @if ($item->bisaDiperpanjang)
                <x-modal-konfirmasi :id="'perpanjang-'.$item->id"
                                    judul="Perpanjang jatuh tempo?"
                                    :action="route('admin.peminjaman.perpanjang', $item)"
                                    method="PATCH" confirm-label="Ya, perpanjang" tone="primary" icon="calendar-plus">
                    <p class="modal-teks">
                        Jatuh tempo buku ini akan ditambah tujuh hari. Perpanjangan hanya dapat dilakukan satu kali
                        dan tidak tersedia bila pinjaman sudah terlambat.
                    </p>

                    <div class="modal-buku mt-3">
                        <x-cover :buku="$item->buku" ukuran="kecil" />
                        <span>
                            <small>Buku yang diperpanjang</small>
                            <strong>{{ $item->buku->judul }}</strong>
                        </span>
                    </div>

                    <dl class="modal-detail mt-3">
                        <dt>Anggota</dt>
                        <dd>{{ $item->anggota->nama }} &middot; {{ $item->anggota->kelas }}</dd>
                        <dt>Jatuh tempo saat ini</dt>
                        <dd class="mono">{{ $item->tgl_jatuh_tempo->format('d/m/Y') }}</dd>
                        <dt>Jatuh tempo setelah diperpanjang</dt>
                        <dd class="mono">{{ $item->tgl_jatuh_tempo->copy()->addDays(7)->format('d/m/Y') }}</dd>
                    </dl>
                </x-modal-konfirmasi>
            @endif
        @endif
    @endforeach
@endsection
