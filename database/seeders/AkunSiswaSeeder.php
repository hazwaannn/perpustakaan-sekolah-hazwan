<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSiswaSeeder extends Seeder
{
    /**
     * Isi kata sandi siswa untuk data anggota yang sudah ada.
     * Aman dijalankan berulang karena hanya memperbarui kolom password.
     */
    public function run(): void
    {
        Anggota::query()->update([
            'password' => Hash::make('password123'),
        ]);

        // Siapkan satu contoh pengajuan pengembalian bila belum ada.
        if (Peminjaman::where('status', 'dipinjam')->whereNotNull('tgl_diajukan_kembali')->doesntExist()) {
            $peminjaman = Peminjaman::where('status', 'dipinjam')
                ->whereNull('tgl_diajukan_kembali')
                ->orderBy('id')
                ->first();

            $peminjaman?->update(['tgl_diajukan_kembali' => today()->toDateString()]);
        }
    }
}
