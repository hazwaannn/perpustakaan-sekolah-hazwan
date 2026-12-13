@extends('layouts.panel')

@section('judul', 'Ubah Buku')

@section('konten')
    @php($kategoriTerpilih = old('kategori_id', $buku->kategori_id))

    <x-page-header eyebrow="Koleksi" judul="Ubah buku"
                   deskripsi="Perbarui data buku {{ $buku->kode_buku }}.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.buku.index')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card>
        <form method="POST" action="{{ route('admin.buku.update', $buku) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <x-form-field for="kategori_id" label="Kategori" :required="true">
                    <select id="kategori_id" name="kategori_id" class="forminput" autofocus
                            @error('kategori_id') aria-invalid="true" aria-describedby="kategori_id-error" @enderror>
                        <option value="">Pilih kategori</option>
                        @foreach ($kategori as $id => $nama)
                            <option value="{{ $id }}" @selected((string) $kategoriTerpilih === (string) $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                </x-form-field>

                <x-form-field for="kode_buku" label="Kode buku" :required="true">
                    <input id="kode_buku" name="kode_buku" type="text" class="forminput"
                           value="{{ old('kode_buku', $buku->kode_buku) }}" maxlength="20"
                           @error('kode_buku') aria-invalid="true" aria-describedby="kode_buku-error" @enderror>
                </x-form-field>

                <x-form-field for="judul" label="Judul" :required="true" class="full">
                    <input id="judul" name="judul" type="text" class="forminput"
                           value="{{ old('judul', $buku->judul) }}" maxlength="200"
                           @error('judul') aria-invalid="true" aria-describedby="judul-error" @enderror>
                </x-form-field>

                <x-form-field for="penulis" label="Penulis" :required="true">
                    <input id="penulis" name="penulis" type="text" class="forminput"
                           value="{{ old('penulis', $buku->penulis) }}" maxlength="100"
                           @error('penulis') aria-invalid="true" aria-describedby="penulis-error" @enderror>
                </x-form-field>

                <x-form-field for="penerbit" label="Penerbit" :required="true">
                    <input id="penerbit" name="penerbit" type="text" class="forminput"
                           value="{{ old('penerbit', $buku->penerbit) }}" maxlength="100"
                           @error('penerbit') aria-invalid="true" aria-describedby="penerbit-error" @enderror>
                </x-form-field>

                <x-form-field for="tahun_terbit" label="Tahun terbit" :required="true">
                    <input id="tahun_terbit" name="tahun_terbit" type="number" class="forminput"
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" min="1900" max="{{ date('Y') }}"
                           @error('tahun_terbit') aria-invalid="true" aria-describedby="tahun_terbit-error" @enderror>
                </x-form-field>

                <x-form-field for="stok" label="Stok" :required="true">
                    <input id="stok" name="stok" type="number" class="forminput"
                           value="{{ old('stok', $buku->stok) }}" min="0"
                           @error('stok') aria-invalid="true" aria-describedby="stok-error" @enderror>
                </x-form-field>

                <x-form-field for="cerita" label="Cerita" class="full"
                              help="Cerita singkat yang hanya bisa dibaca siswa setelah login. Maksimal 5000 karakter.">
                    <textarea id="cerita" name="cerita" class="forminput" rows="6" maxlength="5000"
                              placeholder="Tulis cerita atau sinopsis singkat buku...">{{ old('cerita', $buku->cerita) }}</textarea>
                </x-form-field>

                <x-form-field for="sampul" label="Ganti sampul" class="full"
                              help="Kosongkan bila tidak diganti. JPG/PNG maksimal 2 MB.">
                    @if ($buku->sampul)
                        <div class="mb-3">
                            <x-cover :buku="$buku" ukuran="kecil" />
                        </div>
                    @endif
                    <input id="sampul" name="sampul" type="file" class="forminput" accept="image/jpeg,image/png"
                           @error('sampul') aria-invalid="true" aria-describedby="sampul-error" @enderror>
                </x-form-field>
            </div>

            <div class="form-actions">
                <x-button type="submit" icon="check">Simpan perubahan</x-button>
                <x-button variant="secondary" :href="route('admin.buku.index')">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
