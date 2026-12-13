@extends('layouts.panel')

@section('judul', 'Tambah Kategori')

@section('konten')
    <x-page-header eyebrow="Kategori" judul="Tambah kategori"
                   deskripsi="Nama kategori harus unik agar koleksi mudah dikenali.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.kategori.index')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card class="form-card">
        <form method="POST" action="{{ route('admin.kategori.store') }}">
            @csrf

            <x-form-field for="nama" label="Nama kategori" :required="true"
                          help="Contoh: Fiksi, Nonfiksi, Sejarah.">
                <input id="nama" name="nama" type="text" class="forminput" value="{{ old('nama') }}"
                       maxlength="100" autofocus
                       @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
            </x-form-field>

            <div class="form-actions">
                <x-button type="submit" icon="check">Simpan kategori</x-button>
                <x-button variant="secondary" :href="route('admin.kategori.index')">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
