@extends('layouts.panel')

@section('judul', 'Ubah Anggota')

@section('konten')
    @php
        $anggota = \App\Models\Anggota::findOrFail(request()->route('anggotum'));
        $statusTerpilih = old('status', $anggota->status);
    @endphp

    <x-page-header eyebrow="Keanggotaan" judul="Ubah anggota"
                   deskripsi="Perbarui data anggota {{ $anggota->nis }}.">
        <x-slot:actions>
            <x-button variant="secondary" :href="route('admin.anggota.index')" icon="arrow-left">Kembali</x-button>
        </x-slot:actions>
    </x-page-header>

    <x-card class="form-card">
        <form method="POST" action="{{ route('admin.anggota.update', $anggota) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <x-form-field for="nis" label="NIS" :required="true">
                    <input id="nis" name="nis" type="text" class="forminput"
                           value="{{ old('nis', $anggota->nis) }}" maxlength="20" autofocus
                           @error('nis') aria-invalid="true" aria-describedby="nis-error" @enderror>
                </x-form-field>

                <x-form-field for="nama" label="Nama" :required="true">
                    <input id="nama" name="nama" type="text" class="forminput"
                           value="{{ old('nama', $anggota->nama) }}" maxlength="100"
                           @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                </x-form-field>

                <x-form-field for="kelas" label="Kelas" :required="true">
                    <input id="kelas" name="kelas" type="text" class="forminput"
                           value="{{ old('kelas', $anggota->kelas) }}" maxlength="50"
                           @error('kelas') aria-invalid="true" aria-describedby="kelas-error" @enderror>
                </x-form-field>

                <x-form-field for="no_hp" label="Nomor HP" :required="true" help="Diawali 08 dan diikuti 10 digit angka.">
                    <input id="no_hp" name="no_hp" type="text" class="forminput" inputmode="numeric"
                           value="{{ old('no_hp', $anggota->no_hp) }}" placeholder="081234567890" maxlength="12" pattern="08[0-9]{10}"
                           @error('no_hp') aria-invalid="true" aria-describedby="no_hp-error" @enderror>
                </x-form-field>

                <x-form-field for="status" label="Status" :required="true">
                    <select id="status" name="status" class="forminput"
                            @error('status') aria-invalid="true" aria-describedby="status-error" @enderror>
                        <option value="aktif" @selected($statusTerpilih === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected($statusTerpilih === 'nonaktif')>Nonaktif</option>
                    </select>
                </x-form-field>
            </div>

            <div class="form-actions">
                <x-button type="submit" icon="check">Simpan perubahan</x-button>
                <x-button variant="secondary" :href="route('admin.anggota.index')">Batal</x-button>
            </div>
        </form>
    </x-card>
@endsection
