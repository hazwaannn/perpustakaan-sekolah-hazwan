# Laporan Pengerjaan — Sistem Informasi Perpustakaan SMK Tamansiswa 2 Jakarta

## 1. Identitas

| Item | Keterangan |
|---|---|
| Proyek | `perpustakaan-sekolah-hazwan` |
| Sekolah | SMK Tamansiswa 2 Jakarta — swasta, Terakreditasi A |
| Alamat | Jl. Garuda No. 44, Kemayoran, Jakarta Pusat |
| Framework | Laravel 12 |
| Basis data | `db_perpustakaan1_hzwan` |
| Locale / zona waktu | `id` / `Asia/Jakarta` |
| Identitas visual | Hijau Tamansiswa `#0B5C43`, emas `#D99A16`, kertas hangat `#F7F7F4` |
| Akun uji petugas | `petugas@sekolah.test` / `password123` |
| Akun uji siswa | NIS `2026001` / `password123` |
| Cakupan | F-01 sampai F-08 (wajib) dan T-01 sampai T-05 (tambahan) |

## 2. Rancangan

### ERD ringkas

```text
users (id, name, email UNIQUE, password, timestamps)

kategori (id, nama UNIQUE, timestamps)
   └── hasMany buku

buku (id, kategori_id FK RESTRICT, kode_buku UNIQUE, judul, penulis,
      penerbit, tahun_terbit, stok, sampul NULLABLE, timestamps)
   ├── belongsTo kategori
   └── hasMany peminjaman

anggota (id, nis UNIQUE, nama, kelas, no_hp,
         status ENUM('aktif','nonaktif'), password, remember_token, timestamps)
   └── hasMany peminjaman

peminjaman (id, anggota_id FK RESTRICT, buku_id FK RESTRICT, tgl_pinjam,
            tgl_jatuh_tempo, tgl_kembali NULLABLE, tgl_diajukan_kembali NULLABLE,
            status ENUM('dipinjam','dikembalikan'), denda, timestamps)
   ├── belongsTo anggota
   └── belongsTo buku
```

Seluruh foreign key dideklarasikan sebagai constraint dengan `restrictOnDelete()` pada migration.

### Daftar route

| Method | URI | Aksi | Akses |
|---|---|---|---|
| GET | `/` | `KatalogController@index` | Publik |
| GET | `/buku/{buku}` | `KatalogController@show` | Publik |
| GET, POST | `/login` | `AuthController@showLogin`, `@login` | Tamu |
| POST | `/logout` | `AuthController@logout` | Petugas |
| GET, POST | `/login-siswa` | `AuthController@showSiswaLogin`, `@siswaLogin` | Tamu |
| GET, POST | `/register-siswa` | `AuthController@showSiswaRegister`, `@siswaRegister` | Tamu |
| POST | `/logout-siswa` | `AuthController@siswaLogout` | Siswa |
| GET | `/siswa` | `SiswaController@dashboard` | Siswa |
| GET, POST | `/siswa/pinjam` | `SiswaController@create`, `@store` | Siswa |
| GET | `/siswa/riwayat` | `SiswaController@riwayat` | Siswa |
| PATCH | `/siswa/peminjaman/{peminjaman}/kembali` | `SiswaController@ajukanKembali` | Siswa |
| PATCH | `/siswa/peminjaman/{peminjaman}/batal` | `SiswaController@batalkanPengajuan` | Siswa |
| GET | `/admin` | Redirect ke `/admin/peminjaman` | Petugas |
| Resource | `/admin/kategori` | `KategoriController` tanpa `show` | Petugas |
| Resource | `/admin/buku` | `BukuController` | Petugas |
| Resource | `/admin/anggota` | `AnggotaController` tanpa `show` | Petugas |
| GET | `/admin/peminjaman` | `PeminjamanController@index` | Petugas |
| GET | `/admin/peminjaman/create` | `PeminjamanController@create` | Petugas |
| POST | `/admin/peminjaman` | `PeminjamanController@store` | Petugas |
| GET | `/admin/laporan` | `PeminjamanController@laporan` | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/kembali` | `PeminjamanController@kembalikan` | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/verifikasi` | `PeminjamanController@verifikasi` | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/perpanjang` | `PeminjamanController@perpanjang` | Petugas |

### Sketsa halaman

- **Katalog publik**: header, panel pencarian, filter kategori, grid 8 kartu per halaman, pagination dengan query string, rail kategori dan info perpustakaan.
- **Detail buku**: sampul/placeholder, judul, kode, kategori, penulis, penerbit, tahun, stok, dan label “Sedang dipinjam semua” bila stok 0.
- **Login petugas**: form email dan kata sandi di `/login`, pesan galat Bahasa Indonesia, email tetap terisi, aksen emas; tidak ada tautan register petugas.
- **Login siswa**: form NIS dan kata sandi di `/login-siswa`, aksen hijau, deskripsi dan tautan perpindahan peran berbeda dari login petugas.
- **Register siswa**: form NIS, nama, kelas, nomor HP, kata sandi, dan konfirmasi di `/register-siswa`; NIS duplikat dan HP di luar format `08xxxxxxxxxx` ditolak; akun baru dibuat dengan status aktif dan langsung masuk ke ruang siswa. Petugas tidak dapat mendaftar mandiri.
- **Panel petugas**: sidebar navigasi, ringkasan (5 kartu statistik, 5 pinjaman terbaru, 5 buku terpopuler), tabel CRUD, filter status “Menunggu verifikasi”, modal konfirmasi hapus/pengembalian/perpanjangan/verifikasi, dan toast sukses.
- **Panel siswa**: sidebar khusus dengan profil NIS/kelas, 5 kartu statistik, pinjaman aktif dengan tombol ajukan/batalkan pengembalian, alur tiga langkah, form pinjam buku, dan riwayat dengan filter status.
- **Laporan periode**: filter tanggal awal–akhir, ringkasan transaksi, rincian tabel, dan tombol cetak dengan `@media print`.

## 3. Status fitur wajib

| Kode | Fitur | Status | Catatan |
|---|---|---|---|
| F-01 | Login petugas | Sesuai | `/admin/*` dilindungi `auth:web`; password di-hash; logout tersedia; redirect ke `/admin/peminjaman`. Login siswa memakai guard `siswa` terpisah. |
| F-02 | Katalog dan detail buku | Sesuai | `paginate(8)->withQueryString()`, pencarian judul/penulis/kode, filter kategori, detail lengkap. |
| F-03 | CRUD kategori | Sesuai | Nama wajib/unik; kategori bersuku tidak bisa dihapus. |
| F-04 | CRUD buku | Sesuai | Kode unik, tahun 4 digit ≤ tahun berjalan, stok ≥ 0, JPG/PNG ≤ 2 MB, file lama dihapus saat diganti, buku pernah dipinjam tidak bisa dihapus. |
| F-05 | CRUD anggota | Sesuai | NIS unik, nama/kelas wajib, HP `08` + 10 digit, status aktif/nonaktif. |
| F-06 | Peminjaman | Sesuai | `DB::transaction()`, stok > 0, anggota aktif, maksimal 3 aktif, tidak boleh judul sama, stok −1, jatuh tempo +7 hari. |
| F-07 | Pengembalian dan denda | Sesuai | `DB::transaction()`, tanggal kembali hari ini, status dikembalikan, stok +1, denda Rp1.000/hari terlambat. |
| F-08 | Riwayat peminjaman | Sesuai | Filter `dipinjam`/`dikembalikan`/`terlambat`, pencarian nama anggota, badge merah untuk terlambat. |

### Status tantangan tambahan

| Kode | Fitur | Status | Catatan |
|---|---|---|---|
| T-01 | Dashboard ringkasan | Selesai | 5 kartu statistik, 5 peminjaman terbaru, 5 buku paling sering dipinjam. |
| T-02 | Laporan per periode | Selesai | Filter tanggal awal–akhir, ringkasan, rincian transaksi, dan tombol cetak dengan `@media print`. |
| T-03 | Perpanjangan +7 hari | Selesai | Satu kali per pinjaman, hanya bila belum terlambat; tanpa kolom baru pada database. |
| T-04 | Peran petugas dan siswa | Selesai | Dua guard (`web`, `siswa`), dua halaman login, dua panel dengan tugas berbeda. Siswa meminjam dan mengajukan pengembalian; petugas memverifikasi pengembalian, mengecek denda, dan mengelola data. |
| T-05 | Register siswa saja | Selesai | Hanya `/register-siswa`; kata sandi di-hash, NIS unik, HP `08` + 10 digit, konfirmasi kata sandi, langsung login dengan guard `siswa`. Route dan tautan register petugas dihapus. |

### Pembagian tugas

| Peran | Boleh | Tidak boleh |
|---|---|---|
| Petugas | Kelola kategori/buku/anggota, catat peminjaman, verifikasi pengembalian siswa, perpanjang jatuh tempo, cetak laporan | Meminjam buku untuk diri sendiri lewat panel siswa |
| Siswa | Lihat katalog, pinjam maksimal 3 buku, ajukan/batalkan pengembalian, lihat riwayat dan denda sendiri | Mengelola katalog/anggota, memverifikasi pengembalian, melihat pinjaman siswa lain |

Akun petugas dibuat oleh administrator/seed, bukan melalui pendaftaran publik. Siswa dapat mendaftar sendiri dengan NIS yang belum terdaftar.

## 4. Hasil uji 7 skenario

Berikut memakai **keterangan** sebagaimana diperbolehkan jobsheet (bukan tangkapan layar).

| No | Skenario | Hasil | Keterangan |
|---|---|---|---|
| 1 | Membuka `/admin/peminjaman` tanpa login | Lulus | Middleware `auth` mengarahkan ke `/login`; setelah login petugas masuk ke `/admin/peminjaman`. Diuji oleh `test_halaman_admin_membutuhkan_login`. |
| 2 | Menambah buku dengan `kode_buku` sudah ada | Lulus | Validasi `unique:buku,kode_buku` menolak dengan pesan “Kode buku sudah digunakan.” Input lain dipertahankan lewat `old()`. Diuji oleh `test_kode_buku_duplikat_ditolak`. |
| 3 | Meminjam buku dengan stok 0 | Lulus | Error field `buku_id`: “Stok buku tidak tersedia.” Transaksi dibatalkan, jumlah peminjaman tetap 10. Diuji oleh `test_peminjaman_buku_stok_nol_ditolak`. |
| 4 | Anggota dengan 3 pinjaman aktif meminjam buku ke-4 | Lulus | Error field `anggota_id`: “Anggota sudah memiliki 3 pinjaman aktif.” Stok buku ke-4 tidak berubah. Diuji oleh `test_batas_tiga_pinjaman_aktif_ditegakkan`. |
| 5 | Mengembalikan buku 3 hari setelah jatuh tempo | Lulus | Status `dikembalikan`, `denda = 3000`, `tgl_kembali = hari ini`, stok bertambah 1. Diuji oleh `test_pengembalian_terlambat_tiga_hari_menghasilkan_denda_rp3000`. |
| 6 | Menghapus kategori yang masih memiliki buku | Lulus | Ditolak dengan session `galat`: “Kategori tidak dapat dihapus karena masih memiliki buku.” Data kategori tetap ada. Diuji oleh `test_kategori_yang_masih_memiliki_buku_tidak_dapat_dihapus`. |
| 7 | Cari kata kunci + pilih kategori, lalu halaman 2 | Lulus | `paginate(8)->withQueryString()` menjaga `q` dan `kategori`. Diuji oleh `test_pencarian_dan_filter_katalog_tetap_terbawa_di_halaman_dua` dengan 10 buku uji; tautan pagination masih memuat `q=Uji%20Paginasi` dan `kategori=1`. |

## 5. Verifikasi teknis

| Perintah / pengecekan | Hasil |
|---|---|
| `php artisan migrate:fresh --seed` | Berjalan; 1 petugas, 6 kategori, 24 buku (12 pelajaran + 12 tambahan), 8 anggota (7 aktif), 10 peminjaman, 1 pengajuan pengembalian |
| `php artisan migrate` + `db:seed --class=AkunSiswaSeeder` | Berjalan pada basis data yang sudah ada tanpa menghapus data |
| `php artisan storage:link` | Tautan `public/storage` → `storage/app/public` berhasil dibuat |
| `php artisan view:clear`, `config:clear`, `route:clear` | Berhasil |
| `npm run build` | Berhasil; Vite menghasilkan `public/build/manifest.json`, CSS Tailwind, dan JS aplikasi |
| `php artisan migrate` | Berhasil menambah kolom `cerita` dan mengisi 24 buku lama tanpa menghapus data peminjaman |
| `php artisan test` | **26 passed, 174 assertions** |
| Ekspor database (`mysqldump`) | `database/sql/perpustakaan-sekolah-hazwan.sql` (31,6 KB) berisi 13 tabel, 6 tabel data, dan 3 foreign key; tidak memuat kredensial database |
| Impor ulang file SQL ke database kosong | Berhasil tanpa error; jumlah baris (1 petugas, 6 kategori, 24 buku, 10 anggota, 11 peminjaman, 10 migration) dan checksum keenam tabel identik dengan database lokal |
| Render halaman publik, kedua halaman login, halaman register siswa, panel petugas, dan panel siswa | Status 200, tanpa marker `Whoops`, `ParseError`, atau `ErrorException` |
| Console browser | Tidak ada error JavaScript |
| Identitas & logo sekolah | Nama sekolah, akreditasi, dan alamat tampil di header/footer/auth; `logo-sekolah.jpg` terdeteksi di katalog, login, register siswa, sidebar/topbar panel, dan kop laporan cetak, tanpa overflow |
| Navigasi & gambar | Header publik hanya menampilkan Login dan Register; `perpustakaan.jpg` tampil di panel login; 24 sampul JPG dari Gramedia tampil di katalog, halaman detail, kartu pilihan Pinjam buku, beranda/riwayat siswa, dan tabel/dialog petugas |
| Empty state | Judul seragam “Belum ada data” dengan deskripsi kontekstual |
| Validasi | Pesan tampil di bawah field terkait dan input lama tetap terisi |
| CSRF & konfirmasi | Semua form POST memuat `@csrf`; hapus, pengembalian, perpanjangan, dan verifikasi memakai modal, tanpa `confirm()` |
| Dashboard | 5 kartu statistik, 5 baris peminjaman terbaru, 5 baris buku terpopuler tampil tanpa overflow |
| Laporan periode | Filter tanggal berfungsi, tabel rinci tampil, tombol cetak tersedia, area di luar periode tidak ditampilkan |
| Perpanjangan | +7 hari berhasil sekali; percobaan kedua dan pinjaman terlambat ditolak |
| Peran | Login siswa redirect ke `/siswa`, login petugas redirect ke `/admin/peminjaman`; masing-masing menolak halaman yang lain |
| Alur pengembalian | Siswa mengajukan (stok belum berubah), petugas memverifikasi (stok +1, denda dihitung, status dikembalikan) |
| Register | Siswa baru tersimpan dengan kata sandi ter-hash dan langsung login di guard `siswa`; NIS duplikat dan HP salah ditolak. `/register` serta tautan register petugas tidak tersedia |
| Menu aktif petugas | Hanya satu dari “Ringkasan & peminjaman” / “Verifikasi pengembalian” yang aktif, baik di halaman biasa maupun dengan filter `?status=menunggu` |
| Peta lokasi | Google Maps Embed tampil di blok “Lokasi perpustakaan” halaman awal katalog, lengkap dengan tautan “Buka di Google Maps” |
| Cerita buku | Kolom `cerita` terisi untuk 24 judul; tamu dan petugas hanya melihat kartu terkunci tanpa teks, siswa yang login melihat cerita lengkap; petugas bisa menambah/mengubah lewat form admin |

## 6. Catatan tantangan tambahan

Seluruh tantangan tambahan sudah dikerjakan setelah cakupan wajib selesai:

- Dashboard pada `/admin/peminjaman` menampilkan total judul buku, anggota aktif, pinjaman aktif, pinjaman terlambat, total denda bulan ini, 5 peminjaman terbaru, dan 5 buku paling sering dipinjam.
- Laporan `/admin/laporan` menyaring transaksi berdasarkan tanggal pinjam dan memiliki tampilan siap cetak melalui `@media print`.
- Perpanjangan +7 hari tersedia satu kali untuk pinjaman aktif yang belum terlambat. Status “sudah diperpanjang” diidentifikasi dari perbandingan `tgl_jatuh_tempo` dengan `tgl_pinjam + 7 hari`, sehingga tidak perlu menambah kolom atau migration baru.
- Login petugas dan siswa memakai guard berbeda (`web` dan `siswa`). Model `Anggota` mewarisi `Authenticatable` dengan `nis` sebagai identifier, sehingga sesi siswa tidak bertabrakan dengan sesi petugas.
- Identitas tampilan diubah menjadi **Perpustakaan SMK Tamansiswa 2 Jakarta** dan terpusat di `config/sekolah.php`. Sekolahnya tetap SMK Tamansiswa 2 Jakarta (swasta, Terakreditasi A, Jl. Garuda No. 44, Kemayoran, Jakarta Pusat). Palet memakai hijau tua `#0B5C43` dan emas `#D99A16`, diambil dari identitas hijau–emas–putih Tamansiswa; kertas hangat `#F7F7F4` menjaga keterbacaan.
- Komponen `x-logo-sekolah` otomatis memakai `logo-sekolah.svg`, `.png`, atau `.jpg` dari `public/images/` bila tersedia. Berkas lampiran `images (1).jpg` dipasang sebagai `public/images/logo-sekolah.jpg` dan bisa diganti dengan logo final kapan saja; tanpa berkas logo, penanda brand berupa garis hijau–emas tetap tampil. Logo dipasang di header publik, halaman auth, sidebar petugas/siswa, topbar saat sidebar kolaps di layar kecil, serta kop laporan yang tetap tampil saat dicetak.
- Ilustrasi vector rak buku dan ruang baca yang dikirim dipasang sebagai `public/images/perpustakaan.jpg` dan ditampilkan di panel sisi halaman login. Lapisan warna hijau–emas dan filter lembut membuat gambar menyatu dengan palet sekolah.
- Katalog memakai 24 sampul JPG yang diunduh dari Gramedia (`ebooks.gramedia.com` dan `gramedia.com`). Dua belas di antaranya adalah buku pelajaran SMA/SMK kelas 10–12 Kurikulum Merdeka; sisanya cerita, biografi, sejarah kuliner, dan agama. Sumber URL dicatat di `storage/app/public/sampul/SUMBER-GRAMEDIA.txt`.
- Header publik disederhanakan menjadi tautan **Login** dan **Register** saja. Label “Login Petugas”/“Login Siswa” tidak dipakai di navigasi, meski halaman login peran tetap tersedia dan saling terhubung di dalam halaman.
- Halaman **Pinjam buku** siswa kini menampilkan sampul buku sebagai kartu pilihan yang bisa digulir, sehingga daftar buku tidak lagi berupa teks saja. Sampul yang sama juga dipakai di beranda siswa, riwayat siswa, ringkasan dan tabel peminjaman petugas, serta dialog konfirmasi.
- Dialog konfirmasi diperbaiki agar bagian bawahnya dapat digulir: area isi memakai `overflow-y: auto` dengan batas tinggi, form menjadi flex container, dan footer tombol tetap menempel di bawah. Panel foto login juga bisa digulir pada layar pendek.
- Nuansa “hijau asri dan murni” dibuat dengan gradasi hijau daun di latar, header, dan panel login, bayangan kartu yang lembut, serta token Tailwind `--color-asri`, `--color-asri-garis`, dan `--color-daun`. Warna identitas utama tidak diubah.
- Bug pada sidebar petugas diperbaiki: “Ringkasan & peminjaman” hanya aktif bila filter `status` bukan `menunggu`, sehingga menu tidak lagi dua-duanya menyala saat membuka halaman verifikasi pengembalian.
- Blok “Lokasi perpustakaan” di halaman awal katalog tidak lagi kosong: memuat Google Maps Embed dengan rasio 4:3, alamat sekolah, dan tautan “Buka di Google Maps”. URL tersimpan di `config/sekolah.php` sebagai `peta` dan `peta_link`.
- Cerita singkat untuk 24 judul disimpan di `app/Support/CeritaBuku.php` agar seeder dan migration memakai sumber yang sama. Migration `2026_11_25_000001_add_cerita_to_buku_table.php` menambah kolom `cerita` sekaligus mengisi data lama, sehingga tidak perlu `migrate:fresh`.
- Akses cerita dibatasi di `KatalogController@show`: variabel `cerita` hanya diisi bila `Auth::guard('siswa')->check()`. Untuk tamu dan petugas, atribut `cerita` sengaja dihapus dari model sebelum dirender, sehingga teks tidak bocor di HTML. Halaman detail menampilkan kartu “Cerita terkunci” dan tombol masuk sebagai siswa (untuk petugas, pesan diarahkan untuk keluar terlebih dahulu).
- Seluruh CSS kini memakai Tailwind v4 di `resources/css/app.css` (`@import "tailwindcss"`, `@theme`, `@apply`). Bootstrap CSS dan `tokens.css` lama dihapus; Bootstrap JS tetap dipakai untuk membuka dialog. Aset dimuat via `@vite`, sehingga perubahan gaya perlu `npm run build` atau `npm run dev`.
- Layout diperbarui: header publik sticky dengan latar kaca, kartu katalog bergrid responsif dengan sampul rasio 3:4, panel petugas/siswa memakai sidebar gradient dan area konten terpusat, kartu statistik memakai radius besar, serta dialog memakai sudut membulat dengan isi yang bisa digulir dan footer tombol yang tetap terlihat.
- Tampilan sengaja dibedakan: emas untuk ruang petugas, hijau untuk ruang siswa. Panel siswa hanya memuat menu pinjam, riwayat, dan beranda; panel petugas memuat kelola data, verifikasi, laporan, dan perpanjangan.
- Pengembalian lewat siswa tidak langsung mengubah stok. Kolom `tgl_diajukan_kembali` menandai pengajuan; stok, tanggal kembali, status, dan denda baru diubah saat petugas menekan tombol verifikasi. Alur ini tetap kompatibel dengan pengembalian langsung oleh petugas pada F-07.
- Hanya pendaftaran siswa yang disediakan: `showSiswaRegister`/`siswaRegister` membuat anggota aktif dengan kata sandi ter-hash oleh cast `hashed` pada model `Anggota`, lalu langsung login dengan guard `siswa`. Route, controller, dan view register petugas dihapus; akun petugas berasal dari administrator/seed.

## 7. Kesimpulan

Seluruh kebutuhan fungsional F-01 sampai F-08 dan tantangan tambahan T-01 sampai T-05 sudah sesuai dengan teks jobsheet dan dapat didemonstrasikan. Ketujuh skenario pengujian wajib dinyatakan lulus, ditambah pengujian untuk filter pagination, perpanjangan, laporan periode, pemisahan peran petugas/siswa, register siswa, ketiadaan register petugas, serta tampilan navigasi, ilustrasi perpustakaan, logo, sampul buku di katalog dan menu peminjaman, dialog yang dapat digulir, nuansa hijau asri, pemuasan aset Tailwind melalui Vite, menu aktif petugas yang tunggal, peta lokasi perpustakaan di halaman awal, dan cerita buku yang hanya dapat dibaca oleh siswa yang sudah login.
