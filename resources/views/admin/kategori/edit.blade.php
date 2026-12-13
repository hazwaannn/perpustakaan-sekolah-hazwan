@extends('layouts.panel')

@section('judul', 'Ubah Kategori')

@section('konten')
    <x-page-header eyebrow="Kategori" judul="Ubah kategori"
                   deskripsi="Perbarui nama kategori {{ $kategori->nama }}.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.kategori.index')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card class="form-card">
        <form method="POST" action="{{ route('admin.kategori.update', $kategori) }}">
            @csrf
            @method('PUT')

            <x-form-field for="nama" label="Nama kategori" :required="true"
                          help="Nama baru tidak boleh sama dengan kategori lain.">
                <input id="nama" name="nama" type="text" class="forminput"
                       value="{{ old('nama', $kategori->nama) }}" maxlength="100" autofocus
                       @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
            </x-form-field>

            <div class="form-actions">
                <x-button type="submit" icon="check">Simpan perubahan</x-button>
                <x-button variant="secondary" :href="route('admin.kategori.index')">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
