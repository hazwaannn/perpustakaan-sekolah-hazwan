# Perpustakaan SMK Tamansiswa 2 Jakarta

Sistem Informasi **Perpustakaan SMK Tamansiswa 2 Jakarta** berbasis Laravel 12. Aplikasi ini mengikuti alur dan kebutuhan **Tugas 1: Sistem Informasi Perpustakaan Sekolah** pada jobsheet.

- Sekolah: SMK Tamansiswa 2 Jakarta — sekolah menengah kejuruan swasta, **Terakreditasi A**
- Alamat: Jl. Garuda No. 44, Kemayoran, Jakarta Pusat
- Nama proyek: `perpustakaan-sekolah`
- Nama basis data: `db_perpustakaan1_hzwan`
- PHP: 8.2.12
- Laravel: 12.73.0
- Basis data pengembangan: MySQL/MariaDB
- Locale: `id`
- Zona waktu: `Asia/Jakarta`
- Tampilan: hijau Tamansiswa `#0B5C43`, emas `#D99A16`, warm white `#F7F7F4`; editorial, rapi, dan responsif

## Fitur yang Tersedia

| Kode | Fitur | Status |
|---|---|---|
| F-01 | Login petugas, logout, dan proteksi seluruh URL `/admin/*` | Tersedia |
| F-02 | Katalog publik dengan grid 8 buku per halaman, pencarian, filter kategori, dan detail buku | Tersedia |
| F-03 | CRUD kategori; kategori yang masih memiliki buku tidak bisa dihapus | Tersedia |
| F-04 | CRUD buku dengan kode unik, validasi tahun, upload sampul JPG/PNG maks. 2 MB, dan penghapusan file lama | Tersedia |
| F-05 | CRUD anggota dengan NIS unik, format HP `08xxxxxxxxxx`, dan status aktif/nonaktif | Tersedia |
| F-06 | Peminjaman dalam `DB::transaction()`: stok > 0, anggota aktif, maks. 3 pinjaman aktif, tidak boleh judul sama | Tersedia |
| F-07 | Pengembalian dengan denda Rp1.000 per hari keterlambatan dan stok bertambah 1 | Tersedia |
| F-08 | Riwayat peminjaman dengan filter status dan pencarian nama anggota | Tersedia |

### Tantangan Tambahan

| Kode | Fitur | Status |
|---|---|---|
| T-01 | Dashboard: total judul, anggota aktif, sedang dipinjam, terlambat, denda bulan ini, 5 pinjaman terbaru, 5 buku terpopuler | Tersedia |
| T-02 | Laporan peminjaman per periode dengan tampilan siap cetak | Tersedia |
| T-03 | Perpanjangan satu kali +7 hari selama belum terlambat | Tersedia |
| T-04 | Login petugas dan siswa terpisah (dua guard) dengan tampilan dan tugas berbeda | Tersedia |
| T-05 | Register siswa di `/register-siswa`; pendaftaran petugas tidak disediakan | Tersedia |

### Pembagian Peran

| Peran | Guard | Halaman | Tugas utama |
|---|---|---|---|
| Petugas | `web` | `/admin/*` | Mengelola kategori, buku, anggota; mencatat peminjaman; **memverifikasi pengembalian**; mengecek denda dan laporan; memperpanjang jatuh tempo |
| Siswa | `siswa` | `/siswa/*` | **Meminjam buku**, melihat jatuh tempo, **mengajukan pengembalian**, melihat riwayat dan denda sendiri |

Siswa tidak bisa mengelola katalog atau memverifikasi pengembalian. Petugas tidak bisa meminjam untuk diri sendiri lewat halaman siswa. Keduanya memakai sesi dan guard yang berbeda.

## Instalasi

1. Pastikan PHP 8.2 atau lebih baru, Composer, dan MySQL/MariaDB tersedia.
2. Buat basis data kosong:

   ```sql
   CREATE DATABASE db_perpustakaan1_hzwan
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```

3. Masuk ke folder proyek, lalu jalankan:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan storage:link
   php artisan migrate:fresh --seed
   php artisan serve
   ```

   `.env.example` disiapkan untuk hosting. Untuk pemakaian lokal, ubah dulu `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://localhost`, dan isi `DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD` sesuai MySQL lokal.

4. Buka `http://127.0.0.1:8000`.

> **Menambahkan peran siswa ke basis data yang sudah ada:** jalankan `php artisan migrate` lalu `php artisan db:seed --class=AkunSiswaSeeder`. Seeder ini hanya mengisi kata sandi anggota yang sudah ada dan menyiapkan satu contoh pengajuan pengembalian; tidak menghapus data. Untuk instalasi baru, `migrate:fresh --seed` sudah mencakup semuanya.

> **Logo sekolah:** letakkan berkas logo di `public/images/` dengan nama `logo-sekolah.svg`, `logo-sekolah.png`, atau `logo-sekolah.jpg`. Komponen `resources/views/components/logo-sekolah.blade.php` otomatis memakai berkas yang tersedia di header publik, halaman login/register, sidebar petugas, topbar panel (saat sidebar tersembunyi di layar kecil), sidebar siswa, dan kop laporan cetak. Sebelum logo dimasukkan, tampilan memakai garis aksi hijau–emas. Identitas sekolah diubah terpusat lewat `config/sekolah.php`.

> **Gambar halaman login:** ilustrasi vector rak buku dan ruang baca yang Anda kirim dipasang sebagai `public/images/perpustakaan.jpg` dan ditampilkan di panel sisi halaman login petugas/login siswa. Gambar diberi lapisan hijau–emas serta filter lembut agar serasi dengan palet perpustakaan. Ganti berkas dengan nama sama bila ingin memakai gambar lain.

> **Nama tampilan:** identitas yang muncul di header, sidebar, auth, dan kop laporan adalah **Perpustakaan SMK Tamansiswa 2 Jakarta**. Subtitle disingkat menjadi “Katalog & Peminjaman”, “Ruang petugas”, atau “Ruang siswa” agar tidak mengulang kata “Perpustakaan”.

> **Navigasi publik:** header katalog hanya menampilkan tautan **Login** (ke `/login`) dan **Register** (ke `/register-siswa`). Label “Login Petugas” dan “Login Siswa” tidak dipakai di header; tautan perpindahan peran tetap tersedia di dalam halaman login.

> **Peta lokasi:** blok “Lokasi perpustakaan” di halaman awal katalog memakai Google Maps Embed dan tautan **Buka di Google Maps**. URL keduanya disimpan di `config/sekolah.php` (`peta` dan `peta_link`), sehingga mudah diganti bila alamat berubah.

> **Menu sidebar petugas:** “Ringkasan & peminjaman” dan “Verifikasi pengembalian” sekarang saling eksklusif. Saat filter `?status=menunggu` dibuka, hanya menu **Verifikasi pengembalian** yang aktif; di halaman tanpa filter, hanya **Ringkasan & peminjaman** yang aktif.

> **Cerita buku:** setiap judul memiliki cerita singkat di kolom `cerita`. Teksnya hanya dikirim ke halaman detail bila pembaca login sebagai **siswa** (`Auth::guard('siswa')->check()`); pengunjung dan petugas melihat kartu “Cerita terkunci” tanpa isi cerita. Petugas dapat menambah/mengubahnya lewat form Tambah/Ubah Buku. Jalankan `php artisan migrate` untuk menambah kolom pada database yang sudah ada.

> **Tailwind CSS:** seluruh gaya ditulis di `resources/css/app.css` dengan `@import "tailwindcss"`, `@theme`, dan `@apply`. Bootstrap CSS dan berkas `tokens.css` lama sudah dihapus; Bootstrap JS tetap dipakai hanya untuk perilaku dialog. Jalankan `npm install` lalu `npm run build` (atau `npm run dev` saat mengembangkan), karena layout memuat aset melalui `@vite`.

> **Tampilan hijau asri:** latar memakai gradasi hijau daun dan sentuhan emas yang lembut, kartu diberi bayangan ringan, dan panel login mendapat lapisan daun abstrak. Warna inti tetap `#0B5C43`, `#D99A16`, dan `#F7F7F4`; turunannya didefinisikan sebagai `--color-asri`, `--color-asri-garis`, dan `--color-daun` lewat `@theme` pada `resources/css/app.css`.

> **Sampul di menu:** halaman **Pinjam buku** siswa menampilkan sampul semua buku yang tersedia sebagai kartu pilihan, bukan lagi daftar teks. Sampul juga tampil di beranda siswa, riwayat siswa, ringkasan peminjaman petugas, tabel peminjaman, dan dialog konfirmasi. Dialog memakai area isi yang bisa digulir dengan footer tombol yang tetap terlihat, sehingga bagian bawah tidak terpotong pada layar pendek.

> **Catatan penyimpanan gambar:** sampul disimpan di `storage/app/public/sampul` melalui disk `public`. Jalankan `php artisan storage:link` agar berkas dapat diakses lewat `/storage/{path}`. Tautan tersebut sudah dibuat di lingkungan ini; Laravel 12 juga mengaktifkan `serve => true` pada `config/filesystems.php` sebagai cadangan.
>
> Sampul 24 buku diunduh dari **Gramedia** (`ebooks.gramedia.com` dan `gramedia.com`) lalu disimpan lokal sebagai JPG. Daftar URL sumbernya ada di `storage/app/public/sampul/SUMBER-GRAMEDIA.txt`. Skrip lama `scripts/generate_sampul.ps1` kini tidak dipakai untuk data awal.

## Akun Uji

| Peran | Identitas | Kata sandi | Halaman setelah login |
|---|---|---|---|
| Petugas | `petugas@sekolah.test` | `password123` | `/admin/peminjaman` |
| Siswa | NIS `2026001` s.d. `2026007` | `password123` | `/siswa` |

Halaman login tetap berbeda: `/login` untuk petugas dan `/login-siswa` untuk siswa, tetapi header publik cukup menampilkan **Login** dan **Register**. **Pendaftaran petugas tidak tersedia** — akun petugas dibuat oleh administrator lewat seeder. Siswa mendaftar sendiri di `/register-siswa`. NIS `2026008` berstatus nonaktif dan sengaja ditolak saat login.


## Data Awal Seeder

- 1 akun petugas
- 6 kategori (Pelajaran, Fiksi, Nonfiksi, Sains, Sejarah, Agama)
- 24 buku: 12 buku pelajaran SMA/SMK kelas 10–12 Kurikulum Merdeka dan 12 buku tambahan (cerita, biografi, sejarah, agama), beberapa dengan stok 0; setiap buku memiliki cerita singkat yang hanya tampil untuk siswa yang login
- 24 sampul JPG dari Gramedia, sesuai dengan judul dan kategori buku
- 8 anggota, 1 berstatus nonaktif; setiap anggota aktif memiliki akun siswa ber-NIS dengan kata sandi `password123`
- 10 peminjaman dengan kondisi: sedang dipinjam, terlambat, dikembalikan tepat waktu, dan dikembalikan terlambat dengan denda
- 1 pengajuan pengembalian dari siswa yang menunggu verifikasi petugas

## Rancangan Basis Data

```text
users (id, name, email unik, password, timestamps)

kategori (id, nama unik, timestamps)
   └── hasMany buku

buku (id, kategori_id FK restrict, kode_buku unik, judul, penulis,
      penerbit, tahun_terbit, stok, sampul nullable, timestamps)
   ├── belongsTo kategori
   └── hasMany peminjaman

anggota (id, nis unik, nama, kelas, no_hp, status aktif|nonaktif,
         password, remember_token, timestamps)
   └── hasMany peminjaman

peminjaman (id, anggota_id FK restrict, buku_id FK restrict, tgl_pinjam,
            tgl_jatuh_tempo, tgl_kembali nullable, tgl_diajukan_kembali nullable,
            status dipinjam|dikembalikan, denda, timestamps)
   ├── belongsTo anggota
   └── belongsTo buku
```

## Ringkasan Route

| Method | URI | Fungsi | Akses |
|---|---|---|---|
| GET | `/` | Katalog buku | Publik |
| GET | `/buku/{buku}` | Detail buku | Publik |
| GET, POST | `/login` | Login petugas | Tamu |
| POST | `/logout` | Logout petugas | Petugas |
| GET, POST | `/login-siswa` | Login siswa memakai NIS | Tamu |
| GET, POST | `/register-siswa` | Daftar siswa (NIS, nama, kelas, HP) | Tamu |
| POST | `/logout-siswa` | Logout siswa | Siswa |
| GET | `/siswa` | Beranda siswa | Siswa |
| GET | `/siswa/pinjam` | Form pinjam buku siswa | Siswa |
| POST | `/siswa/pinjam` | Catat pinjaman sendiri | Siswa |
| GET | `/siswa/riwayat` | Riwayat pinjaman siswa | Siswa |
| PATCH | `/siswa/peminjaman/{peminjaman}/kembali` | Ajukan pengembalian | Siswa |
| PATCH | `/siswa/peminjaman/{peminjaman}/batal` | Batalkan pengajuan | Siswa |
| resource | `/admin/kategori` | Kelola kategori | Petugas |
| resource | `/admin/buku` | Kelola buku | Petugas |
| resource | `/admin/anggota` | Kelola anggota | Petugas |
| GET | `/admin/peminjaman` | Riwayat dan verifikasi pengembalian | Petugas |
| GET | `/admin/peminjaman/create` | Form peminjaman | Petugas |
| POST | `/admin/peminjaman` | Catat peminjaman | Petugas |
| GET | `/admin/laporan` | Laporan peminjaman per periode | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/kembali` | Pengembalian + denda | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/verifikasi` | Verifikasi pengembalian siswa | Petugas |
| PATCH | `/admin/peminjaman/{peminjaman}/perpanjang` | Perpanjangan +7 hari | Petugas |

Jalankan `php artisan route:list` untuk melihat daftar lengkap.

## Pengujian

Jalankan:

```bash
php artisan test
```

Hasil terakhir: **26 pengujian lulus (174 assertions)**, mencakup:

| Skenario jobsheet | Hasil |
|---|---|
| `/admin/peminjaman` tanpa login diarahkan ke halaman login | Lulus |
| Kode buku duplikat ditolak dan pesan validasi tampil | Lulus |
| Peminjaman buku dengan stok 0 ditolak | Lulus |
| Anggota dengan 3 pinjaman aktif tidak dapat meminjam lagi | Lulus |
| Pengembalian 3 hari setelah jatuh tempo menghasilkan denda Rp3.000 dan stok +1 | Lulus |
| Kategori yang masih memiliki buku tidak dapat dihapus | Lulus |
| Anggota nonaktif tidak dapat meminjam | Lulus |
| Pencarian dan filter katalog berfungsi | Lulus |
| Pencarian + filter katalog tetap terbawa ke halaman 2 | Lulus |
| Login benar berhasil; login salah menampilkan pesan bahasa Indonesia | Lulus |
| Perpanjangan +7 hari hanya satu kali | Lulus |
| Pinjaman terlambat tidak dapat diperpanjang | Lulus |
| Laporan per periode menampilkan transaksi terfilter | Lulus |
| Login siswa terpisah dari login petugas | Lulus |
| Petugas tidak dapat mengakses halaman siswa | Lulus |
| Siswa meminjam buku sendiri dan batas tiga pinjaman ditegakkan | Lulus |
| Siswa mengajukan pengembalian, lalu petugas memverifikasi | Lulus |
| Register siswa membuat anggota aktif serta memilah NIS dan format HP | Lulus |
| Halaman dan route pendaftaran petugas tidak tersedia | Lulus |
| Logo sekolah tampil di katalog, kedua login, register siswa, panel petugas, panel siswa, dan laporan cetak | Lulus |
| Header publik memakai Login/Register, nama “Perpustakaan SMK Tamansiswa 2 Jakarta”, ilustrasi rak buku tampil di login, sampul Gramedia tampil di katalog | Lulus |
| Sampul tampil sebagai kartu pilihan di Pinjam buku, di tabel/dialog peminjaman, dan dialog dapat digulir sampai bawah | Lulus |
| Tata letak hijau asri tanpa overflow horizontal pada halaman publik, login, dan panel | Lulus |
| Aset CSS/JS dimuat lewat Vite dari Tailwind tanpa Bootstrap CSS atau `tokens.css` lama | Lulus |
| Menu sidebar petugas hanya satu yang aktif pada Ringkasan/Verifikasi | Lulus |
| Google Maps Embed dan tautan lokasi tampil di halaman awal katalog | Lulus |
| Cerita buku terkunci untuk tamu/petugas dan tampil penuh untuk siswa yang login | Lulus |
| Petugas dapat menambah dan memperbarui cerita buku lewat form admin | Lulus |

Rekap ketujuh skenario jobsheet dan keterangannya ada di [LAPORAN.md](LAPORAN.md).

## Deploy ke Hosting

Panduan lengkap ada di [DEPLOYMENT.md](DEPLOYMENT.md): memilih hosting, membuat database MySQL di cPanel, mengimpor `database/sql/perpustakaan-sekolah-hazwan.sql`, mengunggah proyek, mengisi `.env`, `storage:link`, domain, dan SSL.

Ringkasnya:

1. Siapkan paket: `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build`.
2. Buat database + user di cPanel, lalu impor file SQL lewat phpMyAdmin.
3. Unggah proyek, arahkan document root ke `public/`, dan isi `.env` dengan kredensial hosting.
4. Jalankan `php artisan key:generate`, `php artisan storage:link`, dan `php artisan optimize`.
5. Aktifkan SSL, lalu uji `https://domain/.env` harus 404.

Ekspor database dibuat dari data lokal (1 petugas, 6 kategori, 24 buku, 10 anggota, 11 peminjaman) dan sudah diuji impor ulang ke database kosong dengan jumlah baris serta checksum yang sama. File SQL sengaja tidak di-commit karena berisi hash kata sandi pengguna.

## Catatan Implementasi

- Seluruh model menggunakan `$table` eksplisit karena nama tabel berbahasa Indonesia.
- `$fillable` didefinisikan secara eksplisit pada semua model.
- Validasi memakai pesan bahasa Indonesia dan `old()` pada form.
- Daftar buku dan peminjaman memakai eager loading `with()` untuk menghindari N+1 query.
- Semua form memuat CSRF; form hapus meminta konfirmasi.
- Paginasi memakai `paginate(8)->withQueryString()` pada katalog sehingga pencarian dan filter tetap terbawa.
- Proses peminjaman, pengembalian, dan perpanjangan dibungkus `DB::transaction()`.
- Status “sudah diperpanjang” tidak memakai kolom baru: jatuh tempo dibandingkan dengan `tgl_pinjam + 7 hari`, sehingga skema database tidak berubah.
- Laporan per periode memakai `@media print` untuk menyembunyikan navigasi dan menampilkan tabel rapi saat dicetak.
- Dua guard sesi: `web` untuk petugas dan `siswa` untuk anggota. Model `Anggota` extends `Authenticatable` dengan `nis` sebagai identifier login.
- Alur pengembalian siswa memakai kolom `tgl_diajukan_kembali`; stok baru bertambah dan status berubah setelah petugas memverifikasi.
- `AkunSiswaSeeder` dapat dijalankan ulang untuk mengisi kata sandi anggota yang sudah ada tanpa menghapus data.
- Hanya siswa yang bisa mendaftar mandiri di `/register-siswa`; validasi memakai pesan bahasa Indonesia dan kata sandi di-hash otomatis lewat cast `hashed` pada `Anggota`. Akun petugas hanya berasal dari seeder/administrator.
- Identitas sekolah terpusat di `config/sekolah.php`, sedangkan warna dan komponen tampilan terpusat di `resources/css/app.css` melalui Tailwind `@theme`: hijau tua `#0B5C43` sebagai warna utama Tamansiswa, emas `#D99A16` sebagai aksen, dengan kertas hangat `#F7F7F4`.
