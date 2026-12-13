@extends('layouts.siswa')

@section('judul', 'Pinjam buku')

@section('konten')
    <x-page-header eyebrow="Ruang siswa" judul="Pinjam buku"
                   deskripsi="Pilih buku yang tersedia. Peminjaman otomatis jatuh tempo tujuh hari dari hari ini.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('siswa.dashboard')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($jumlahAktif >= 3)
        <x-card class="mb-4">
            <x-empty-state icon="book-x" judul="Belum ada data"
                           deskripsi="Anda sudah memiliki 3 pinjaman aktif. Ajukan pengembalian buku terlebih dahulu sebelum meminjam lagi.">
                <x-slot:action>
                    <x-button :href="route('siswa.riwayat')" icon="history">Lihat pinjaman saya</x-button>
                </x-slot:action>
            </x-empty-state>
        </x-card>
    @elseif ($buku->isEmpty())
        <x-card>
            <x-empty-state icon="library" judul="Belum ada data"
                           deskripsi="Saat ini tidak ada buku yang dapat dipinjam. Silakan cek kembali nanti atau lihat katalog.">
                <x-slot:action>
                    <x-button variant="secondary" :href="route('katalog')" icon="library">Lihat katalog</x-button>
                </x-slot:action>
            </x-empty-state>
        </x-card>
    @else
        <div class="form-layout">
            <x-card>
                <form method="POST" action="{{ route('siswa.pinjam.store') }}">
                    @csrf

                    <x-form-field for="buku_id" label="Pilih buku" :required="true"
                                  help="Hanya buku dengan stok tersedia dan belum Anda pinjam yang ditampilkan. Klik sampul buku untuk memilih.">
                        <div class="pilih-buku-grid" role="radiogroup" aria-label="Buku yang tersedia">
                            @foreach ($buku as $item)
                                @php
                                    $idBuku = $loop->first ? 'buku_id' : 'buku-'.$item->id;
                                    $terpilih = (string) old('buku_id') === (string) $item->id;
                                @endphp
                                <label class="pilih-buku-card {{ $terpilih ? 'is-pilih' : '' }}" for="{{ $idBuku }}">
                                    <input class="pilih-buku-input" type="radio" name="buku_id"
                                           id="{{ $idBuku }}" value="{{ $item->id }}" @checked($terpilih)>
                                    <x-cover :buku="$item" />
                                    <span class="pilih-buku-info">
                                        <span class="pilih-buku-kategori">{{ $item->kategori?->nama ?? 'Umum' }}</span>
                                        <strong>{{ $item->judul }}</strong>
                                        <span class="pilih-buku-penulis">{{ $item->penulis }}</span>
                                        <span class="pilih-buku-meta mono">{{ $item->kode_buku }} &middot; {{ $item->stok }} tersedia</span>
                                    </span>
                                    <span class="pilih-buku-centang" aria-hidden="true"><i data-lucide="check"></i></span>
                                </label>
                            @endforeach
                        </div>
                    </x-form-field>

                    <div class="form-actions">
                        <x-button type="submit" icon="check">Ajukan peminjaman</x-button>
                        <x-button variant="secondary" :href="route('siswa.dashboard')">Batal</x-button>
                    </div>
                </form>
            </x-card>

            <div class="form-side">
                <x-card title="Perhitungan tanggal">
                    <dl class="detail-list">
                        <dt>Tanggal pinjam</dt>
                        <dd>{{ now()->translatedFormat('d F Y') }}</dd>
                        <dt>Jatuh tempo</dt>
                        <dd>{{ now()->copy()->addDays(7)->translatedFormat('d F Y') }}</dd>
                        <dt>Lama pinjam</dt>
                        <dd>7 hari</dd>
                    </dl>
                </x-card>

                <x-card title="Ketentuan singkat">
                    <ul class="ketentuan-list">
                        <li>Maksimal <strong>3 buku</strong> dipinjam bersamaan.</li>
                        <li>Judul yang sama tidak boleh dipinjam dua kali.</li>
                        <li>Pengembalian wajib diajukan, lalu <strong>diverifikasi petugas</strong>.</li>
                        <li>Denda Rp1.000 per hari bila terlambat.</li>
                    </ul>
                </x-card>
            </div>
        </div>
    @endif
@endsection
