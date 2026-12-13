@extends('layouts.panel')

@section('judul', 'Catat Peminjaman')

@section('konten')
    <x-page-header eyebrow="Peminjaman" judul="Catat peminjaman"
                   deskripsi="Tanggal pinjam otomatis hari ini dan jatuh tempo tujuh hari kemudian.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.peminjaman.index')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($anggota->isEmpty() || $buku->isEmpty())
        <x-card>
            <x-empty-state icon="book-x" judul="Belum ada data"
                           deskripsi="Peminjaman memerlukan anggota berstatus aktif dan buku dengan stok tersedia. Lengkapi salah satunya terlebih dahulu.">
                <x-slot:action>
                    @if ($anggota->isEmpty())
                        <x-button :href="route('admin.anggota.create')" icon="plus">Tambah anggota</x-button>
                    @endif
                    @if ($buku->isEmpty())
                        <x-button variant="secondary" :href="route('admin.buku.create')" icon="plus">Tambah buku</x-button>
                    @endif
                </x-slot:action>
            </x-empty-state>
        </x-card>
    @else
        <div class="form-layout">
            <x-card>
                <form method="POST" action="{{ route('admin.peminjaman.store') }}">
                    @csrf

                    <div class="form-grid">
                        <x-form-field for="anggota_id" label="Anggota" :required="true"
                                      help="Hanya anggota aktif yang ditampilkan. Maksimal 3 pinjaman aktif per anggota.">
                            <select id="anggota_id" name="anggota_id" class="forminput" autofocus
                                    @error('anggota_id') aria-invalid="true" aria-describedby="anggota_id-error" @enderror>
                                <option value="">Pilih anggota</option>
                                @foreach ($anggota as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('anggota_id') === (string) $item->id)>
                                        {{ $item->nama }} — {{ $item->kelas }}
                                        ({{ $pinjamanAktif->get($item->id, 0) }}/3 aktif)
                                    </option>
                                @endforeach
                            </select>
                        </x-form-field>

                        <x-form-field for="buku_id" label="Buku" :required="true"
                                      help="Hanya buku dengan stok lebih dari 0 yang ditampilkan.">
                            <select id="buku_id" name="buku_id" class="forminput"
                                    @error('buku_id') aria-invalid="true" aria-describedby="buku_id-error" @enderror>
                                <option value="">Pilih buku</option>
                                @foreach ($buku as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('buku_id') === (string) $item->id)>
                                        {{ $item->judul }} — {{ $item->kode_buku }} (stok {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </x-form-field>
                    </div>

                    <div class="form-actions">
                        <x-button type="submit" icon="check">Simpan peminjaman</x-button>
                        <x-button variant="secondary" :href="route('admin.peminjaman.index')">Batal</x-button>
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

                <x-card title="Aturan peminjaman">
                    <ul class="aturan-list">
                        <li>Anggota harus berstatus aktif.</li>
                        <li>Stok buku harus lebih dari nol.</li>
                        <li>Maksimal tiga pinjaman aktif per anggota.</li>
                        <li>Judul yang sama belum boleh dipinjam kembali.</li>
                    </ul>
                </x-card>
            </div>
        </div>
    @endif
@endsection
