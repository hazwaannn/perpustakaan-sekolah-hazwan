<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use App\Support\CeritaBuku;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@sekolah.test',
            'password' => Hash::make('password123'),
        ]);

        $kategoriData = [
            'Pelajaran',
            'Fiksi',
            'Nonfiksi',
            'Sains',
            'Sejarah',
            'Agama',
        ];

        $kategori = [];
        foreach ($kategoriData as $nama) {
            $kategori[$nama] = Kategori::create(['nama' => $nama]);
        }

        $bukuData = [
            // Buku pelajaran wajib SMA/SMK kelas 10–12 (sampul dari Gramedia).
            ['B001', 'Matematika Wajib SMA/SMK Kelas X', 'Tim Penyusun', 'Gramedia', 2021, 5, 'Pelajaran'],
            ['B002', 'Matematika Wajib SMA/SMK Kelas XI', 'Tim Penyusun', 'Gramedia', 2021, 4, 'Pelajaran'],
            ['B003', 'Matematika Wajib SMA/SMK Kelas XII', 'Tim Penyusun', 'Gramedia', 2021, 0, 'Pelajaran'],
            ['B004', 'Buku Sakti Matematika SMA Kelas 10, 11, 12', 'Tim Master Bina Indonesia A+', 'Gramedia', 2024, 6, 'Pelajaran'],
            ['B005', 'Kimia Kelas X Kurikulum Merdeka', 'Nursaadah', 'Gramedia', 2023, 3, 'Sains'],
            ['B006', 'LKS Fisika SMA Kelas 10 Semester 1', 'Tim MGMP', 'Gramedia', 2023, 5, 'Sains'],
            ['B007', 'LKS Biologi SMA Kelas 11 Semester 1', 'Tim MGMP', 'Gramedia', 2023, 4, 'Sains'],
            ['B008', 'LKS Bahasa Indonesia SMA Kelas 10 Semester 1', 'Tim MGMP', 'Gramedia', 2023, 5, 'Pelajaran'],
            ['B009', 'LKS Bahasa Inggris SMA Kelas 11 Semester 2', 'Tim MGMP', 'Gramedia', 2023, 3, 'Pelajaran'],
            ['B010', 'LKS Sejarah Kelas 10 Semester 1', 'Tim MGMP', 'Gramedia', 2023, 0, 'Sejarah'],
            ['B011', 'Ringkasan Materi Matematika Kelas XII', 'Tim Redaksi', 'Gramedia', 2020, 7, 'Pelajaran'],
            ['B012', 'Produk Kreatif & Kewirausahaan SMK Kelas XI–XII', 'Tim Penyusun', 'Gramedia', 2021, 2, 'Pelajaran'],
            // Koleksi tambahan: cerita, biografi, sejarah, dan agama.
            ['B013', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 3, 'Fiksi'],
            ['B014', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 0, 'Fiksi'],
            ['B015', 'Bumi Manusia', 'Pramoedya A. Toer', 'Hasta Mitra', 1980, 2, 'Fiksi'],
            ['B016', 'Atomic Habits', 'James Clear', 'Gramedia', 2018, 4, 'Nonfiksi'],
            ['B017', 'Hujan', 'Tere Liye', 'Gramedia', 2016, 3, 'Fiksi'],
            ['B018', 'Rindu', 'Tere Liye', 'Gramedia', 2014, 2, 'Fiksi'],
            ['B019', 'Laut Bercerita', 'Leila S. Chudori', 'Gramedia', 2017, 2, 'Fiksi'],
            ['B020', 'Yuk, Simak Pak Jakob Berujar', 'Ninok Leksono', 'Gramedia', 2017, 1, 'Nonfiksi'],
            ['B021', 'Katjang Tjina dalam Kuliner Nusantara', 'Tim Redaksi', 'Gramedia', 2023, 2, 'Sejarah'],
            ['B022', "Al-Qur'an dan Terjemahannya", 'Kementerian Agama', 'Gramedia', 2019, 6, 'Agama'],
            ['B023', 'Perjuangan Kemerdekaan dan Pancasila', 'Tim Redaksi', 'Gramedia', 2021, 3, 'Sejarah'],
            ['B024', 'Kamus Kosakata Bahasa Indonesia Kurikulum Merdeka', 'Tim Redaksi', 'Gramedia', 2023, 4, 'Pelajaran'],
        ];

        foreach ($bukuData as [$kode, $judul, $penulis, $penerbit, $tahun, $stok, $namaKategori]) {
            Buku::create([
                'kategori_id' => $kategori[$namaKategori]->id,
                'kode_buku' => $kode,
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun,
                'stok' => $stok,
                'sampul' => 'sampul/'.$kode.'.jpg',
                'cerita' => CeritaBuku::untuk($kode),
            ]);
        }

        $anggotaData = [
            ['2026001', 'Aisyah Putri', 'VII A', '081234567890', 'aktif'],
            ['2026002', 'Budi Santoso', 'VII B', '081234567891', 'aktif'],
            ['2026003', 'Citra Maharani', 'VIII A', '081234567892', 'aktif'],
            ['2026004', 'Dewi Anggraini', 'VIII B', '081234567893', 'aktif'],
            ['2026005', 'Eko Prasetyo', 'IX A', '081234567894', 'aktif'],
            ['2026006', 'Fajar Ramadhan', 'IX B', '081234567895', 'aktif'],
            ['2026007', 'Gita Salsabila', 'IX B', '081234567896', 'aktif'],
            ['2026008', 'Hanif Maulana', 'VII A', '081234567897', 'nonaktif'],
        ];

        $anggota = [];
        foreach ($anggotaData as [$nis, $nama, $kelas, $noHp, $status]) {
            $anggota[$nis] = Anggota::create([
                'nis' => $nis,
                'nama' => $nama,
                'kelas' => $kelas,
                'no_hp' => $noHp,
                'status' => $status,
                'password' => Hash::make('password123'),
            ]);
        }

        $buku = Buku::all()->keyBy('kode_buku');
        $hariIni = today();

        // Offset bertanda: negatif = hari lalu, positif = hari mendatang.
        $peminjamanData = [
            // Sedang dipinjam, belum jatuh tempo.
            ['2026001', 'B001', -2, 5, null, 'dipinjam', 0],
            ['2026001', 'B002', -1, 6, null, 'dipinjam', 0],
            // Anggota dengan 3 pinjaman aktif (untuk uji batas maksimal).
            ['2026002', 'B003', -3, 4, null, 'dipinjam', 0],
            ['2026002', 'B008', -2, 5, null, 'dipinjam', 0],
            ['2026002', 'B012', -2, 5, null, 'dipinjam', 0],
            // Sedang dipinjam dan sudah lewat jatuh tempo.
            ['2026003', 'B014', -10, -3, null, 'dipinjam', 0],
            ['2026007', 'B013', -1, 6, null, 'dipinjam', 0],
            // Sudah dikembalikan terlambat 3 hari => denda Rp3.000.
            ['2026004', 'B010', -20, -13, -10, 'dikembalikan', 3000],
            // Dikembalikan lebih awal => tanpa denda.
            ['2026005', 'B005', -15, -8, -9, 'dikembalikan', 0],
            // Dikembalikan terlambat 3 hari => denda Rp3.000.
            ['2026006', 'B007', -30, -23, -20, 'dikembalikan', 3000],
        ];

        $tanggalDenganOffset = function (int $offset) use ($hariIni) {
            return $offset >= 0
                ? $hariIni->copy()->addDays($offset)->toDateString()
                : $hariIni->copy()->subDays(abs($offset))->toDateString();
        };

        foreach ($peminjamanData as [$nis, $kode, $offsetPinjam, $offsetTempo, $offsetKembali, $status, $denda]) {
            Peminjaman::create([
                'anggota_id' => $anggota[$nis]->id,
                'buku_id' => $buku[$kode]->id,
                'tgl_pinjam' => $tanggalDenganOffset($offsetPinjam),
                'tgl_jatuh_tempo' => $tanggalDenganOffset($offsetTempo),
                'tgl_kembali' => $offsetKembali === null
                    ? null
                    : $tanggalDenganOffset($offsetKembali),
                'status' => $status,
                'denda' => $denda,
            ]);
        }

        // Satu pengembalian sudah diajukan siswa dan menunggu verifikasi petugas.
        Peminjaman::where('anggota_id', $anggota['2026007']->id)
            ->where('buku_id', $buku['B013']->id)
            ->update(['tgl_diajukan_kembali' => $hariIni->toDateString()]);
    }
}
