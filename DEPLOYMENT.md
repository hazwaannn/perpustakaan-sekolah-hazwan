# Panduan Deploy ke Shared Hosting (cPanel)

Panduan ini memindahkan proyek Laravel **Perpustakaan SMK Tamansiswa 2 Jakarta** dari laptop ke hosting agar dapat diakses online 24 jam. Tidak ada fitur, tampilan, atau alur login yang diubah.

## 1. Hasil audit proyek (kondisi saat ini)

| Hal | Nilai |
|---|---|
| Framework | Laravel 12.73.0 |
| PHP lokal | 8.2.12 |
| Database lokal | MariaDB 10.4.32, nama `db_perpustakaan1_hzwan` |
| Jumlah tabel | 13 tabel: 6 tabel data (`users`, `kategori`, `buku`, `anggota`, `peminjaman`, `migrations`) + 7 tabel pendukung (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`) |
| Isi data | 1 petugas, 6 kategori, 24 buku, 10 anggota, 11 peminjaman, 10 baris `migrations` |
| Relasi | 3 foreign key: `buku.kategori_id`, `peminjaman.anggota_id`, `peminjaman.buku_id` |
| Config database | Sudah memakai `.env`, tidak ada host/kredensial yang ditulis di kode |
| Config lokal-only | Hanya nilai default `.env` (`127.0.0.1`, `APP_URL=http://localhost`, `APP_DEBUG=true`) |
| Aset | Tailwind/Vite (`public/build`, di-gitignore) dan 24 sampul JPG di `storage/app/public/sampul` |
| Berkas sensitif | `.env` tidak masuk Git; `.gitignore` sudah menutup `.env`, `vendor/`, `node_modules/`, `public/build/` |

Kesimpulan: kode sudah siap dipindah. Tidak ada host database yang ditulis mati di kode; semua nilai `DB_*` dibaca dari `.env`, sehingga bisa diarahkan ke `localhost`, IP, atau hostname dari penyedia hosting tanpa mengubah file PHP. Yang perlu diganti saat pindah hanyalah isi `.env` di hosting dan pemasangan aset build.

## 2. Yang harus disediakan hosting

- PHP **8.2 atau lebih baru** (8.3 juga boleh), dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `ctype`, `tokenizer`, `xml`, `curl`, `zip`. Ekstensi `gd` tidak wajib karena sampul hanya disimpan apa adanya.
- MySQL 8 atau MariaDB 10.4+. **Bukan** SQLite/PostgreSQL, karena proyek ini memakai MySQL.
- Ruang disk minimal 1 GB (proyek + `vendor` sekitar 65 MB).
- Akses cPanel: File Manager, MySQL Databases, phpMyAdmin, dan sebaiknya **Terminal**.
- Domain yang sudah diarahkan ke hosting (NS/DNS). Untuk domain `sch.id` perlu surat keterangan sekolah saat pembelian.

### Kalau memakai hosting gratis

Hosting gratis bisa dipakai untuk demo, tetapi tidak semuanya cocok. Sebelum mendaftar, pastikan:

- [ ] PHP 8.2+ bisa dipilih (banyak free host masih 7.4/8.1 → Laravel 12 tidak jalan).
- [ ] Tersedia **MySQL** + phpMyAdmin, bukan hanya SQLite.
- [ ] Memakai Apache/LiteSpeed yang membaca `.htaccess` (bukan static host).
- [ ] Document root bisa diarahkan ke `public/`, **atau** `.htaccess` root diizinkan.
- [ ] Ada Terminal/SSH, atau setidaknya symlink bisa dibuat (untuk `storage:link`).
- [ ] Tidak ada paksaan iklan/redirect yang menyisipkan skrip ke halaman login.
- [ ] Batas inode/disk cukup untuk `vendor/` (± 65 MB) dan `public/build`.

Hindari **GitHub Pages, Netlify, Vercel, dan Cloudflare Pages** untuk proyek ini: layanan tersebut menyajikan file statis dan tidak menjalankan PHP/MySQL. Proyek ini juga tidak boleh dihubungkan ke GitHub Pages.

Keterbatasan umum free host: situs bisa “tidur” saat tidak ada pengunjung, resource dibatasi, dan backup tidak otomatis. Untuk perpustakaan sekolah yang dipakai harian, hosting berbayar murah lebih aman. Panduan ini tetap sama untuk keduanya.

## 3. Menyiapkan paket deploy dari laptop

Jalankan di folder proyek (PowerShell):

```powershell
npm ci
npm run build
composer install --no-dev --optimize-autoloader
```

- `npm run build` membuat `public/build/` yang wajib ikut diunggah (folder ini tidak ada di Git).
- `composer install --no-dev` menyiapkan `vendor/` tanpa paket pengujian agar unggahan lebih kecil. Setelah selesai deploy, jalankan `composer install` lagi di laptop bila ingin lanjut mengembangkan/menjalankan `php artisan test`.

Lalu buat ZIP isi proyek. **Jangan sertakan**: `.env`, `.git`, `node_modules`, `storage/logs/*.log`, dan `database/sql` (file SQL diimpor terpisah lewat phpMyAdmin).

> Jika hosting menyediakan Terminal + Composer, Anda boleh mengunggah tanpa `vendor/` dan `public/build/`, lalu menjalankan `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build` di hosting. Cara ZIP di atas tidak memerlukan Node/Composer di hosting.

## 4. Membuat database di cPanel

1. Masuk cPanel → **MySQL® Databases**.
2. Isi **New Database**, misalnya `perpustakaan`. cPanel menambahkan prefix akun, hasilnya seperti `sekolah_perpustakaan`.
3. Isi **New User** dan password kuat. Catat username lengkap (dengan prefix) dan password.
4. Pada **Add User to Database**, pilih user + database, lalu beri **All Privileges**.
5. Catat tiga nilai ini untuk `.env`: nama database, username, password.

## 5. Mengimpor database

### Cara A — impor file SQL (disarankan, data langsung lengkap)

1. cPanel → **phpMyAdmin** → pilih database yang baru dibuat.
2. Tab **Import** → pilih `database/sql/perpustakaan-sekolah-hazwan.sql` → **Go**.
3. File ini berisi struktur 13 tabel + data penting. Tabel `sessions`, `cache`, `jobs` sengaja dibuat kosong.
4. Setelah selesai, pastikan muncul pesan sukses dan tabel `buku` berisi 24 baris.

Catatan penting:

- File memakai `DROP TABLE IF EXISTS`. **Jangan impor ke database yang sudah berisi data penting** karena tabel akan ditimpa.
- File sudah memuat `SET NAMES utf8mb4`, jadi karakter seperti tanda “–” pada judul buku tetap utuh. Jika memakai Terminal, tambahkan `--default-character-set=utf8mb4` saat impor.
- File **tidak** memuat kredensial database. Password pengguna di dalamnya berupa hash bcrypt.
- Setelah impor berhasil, hapus file SQL dari hosting agar tidak tersimpan di ruang web.

### Cara B — migrasi + seeder (hanya bila tidak memakai file SQL)

```bash
php artisan migrate
php artisan db:seed --class=AkunSiswaSeeder
```

Cara ini membangun struktur dari migration, tetapi isi data mengikuti seeder, bukan data laptop. Gunakan Cara A bila ingin data peminjaman yang sudah ada ikut pindah.

## 6. Mengunggah proyek

### Skenario paling aman: document root diarahkan ke `public/`

1. Ekstrak ZIP ke folder di luar `public_html`, misalnya `/home/USER/perpustakaan`.
2. Di cPanel → **Domains** (atau **Addon Domains**), ubah **Document Root** domain ke `/home/USER/perpustakaan/public`.
3. Tidak perlu `.htaccess` root. `.env` dan kode sumber berada di luar web root sehingga tidak bisa diakses browser.

### Skenario cPanel standar: semua file di `public_html`

Banyak hosting tidak mengizinkan document root diubah. Pada kasus ini:

1. Unggah dan ekstrak ZIP langsung ke `public_html` sehingga struktur menjadi `public_html/app`, `public_html/public`, `public_html/vendor`, dan seterusnya.
2. File `.htaccess` di root proyek **wajib ikut terunggah** (sudah disediakan di repo). File ini meneruskan semua permintaan ke `public/` dan menolak akses ke `.env`, `.sql`, `.md`, serta file sensitif lain.
3. **Wajib tes** setelah domain aktif:

   ```text
   https://domain-anda.sch.id/.env        → harus 404 / Forbidden
   https://domain-anda.sch.id/artisan     → harus 404 / Forbidden
   https://domain-anda.sch.id/README.md   → harus 404 / Forbidden
   ```

   Jika salah satu menampilkan isi file, **hentikan** dan pindahkan proyek ke luar `public_html` atau minta hosting mengaktifkan `AllowOverride All`.

> Hosting berbasis LiteSpeed/Apache tetap membaca `.htaccess`. Jika hosting memakai Nginx murni, atur `root` ke folder `public` melalui panel hosting.

## 7. Membuat file `.env` di hosting

1. Salin `.env.example` menjadi `.env` (cPanel File Manager → aktifkan **Show Hidden Files**).
2. Isi minimal bagian berikut:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domain-anda.sch.id

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=sekolah_perpustakaan
DB_USERNAME=sekolah_perpus
DB_PASSWORD=password_database_yang_dibuat
```

3. `APP_KEY` belum diisi. Buat dengan salah satu cara:

   **Dengan Terminal cPanel:**

   ```bash
   php artisan key:generate
   ```

   **Tanpa Terminal:** jalankan di laptop

   ```powershell
   php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
   ```

   lalu tempel hasilnya ke `APP_KEY=...` di `.env` hosting.

4. Jangan menyalin `APP_KEY` dari laptop. Setiap instalasi sebaiknya punya kunci sendiri.

## 8. Perintah Artisan di hosting

Buka **Terminal** cPanel, masuk ke folder proyek, lalu jalankan berurutan:

```bash
php -v                                  # pastikan 8.2+
php artisan storage:link                # membuat public/storage -> storage/app/public
php artisan optimize                    # cache config, route, view
```

Bila Terminal tidak tersedia, minta hosting menjalankan tiga perintah itu, atau minimal:

- `storage:link` wajib agar 24 sampul tampil di `/storage/sampul/...`. Tanpa symlink, gambar akan 404. Jangan menggantinya dengan menyalin folder, karena sampul baru yang diunggah petugas tidak akan muncul.
- `php artisan optimize` boleh dilewati; aplikasi tetap berjalan, hanya sedikit lebih lambat.

Jika tampilan atau route berubah setelah edit `.env`, jalankan:

```bash
php artisan optimize:clear
```

## 9. Permission dan keamanan file

1. Atur permission folder berikut menjadi **755** (atau 775 bila hosting meminta):

   ```text
   storage/
   storage/app/public/
   storage/framework/
   storage/framework/cache/
   storage/framework/sessions/
   storage/framework/views/
   storage/logs/
   bootstrap/cache/
   ```

2. Pastikan `.env` hanya bisa dibaca pemilik, misalnya **600**, lewat File Manager atau:

   ```bash
   chmod 600 .env
   ```

3. Jangan pernah mengunggah `.env` ke GitHub atau membagikan isinya. `.gitignore` sudah menutup file ini.
4. Hapus file `database/sql/*.sql` dari hosting setelah impor.
5. `APP_DEBUG=false` wajib. Dengan `true`, pesan error bisa membocorkan isi database dan path server.

## 10. Menghubungkan domain dan mengaktifkan HTTPS

1. Di panel domain/hosting, arahkan nameserver domain ke hosting (atau ganti A record ke IP hosting). Propagasi DNS bisa beberapa menit sampai 24 jam.
2. Setelah domain menampilkan situs, aktifkan SSL:
   - cPanel → **SSL/TLS Status** → **Run AutoSSL**, atau
   - **Let's Encrypt SSL** → issue untuk domain dan `www`.
3. Aktifkan **Force HTTPS Redirect** di cPanel (atau menu SSL). Pastikan `APP_URL` sudah memakai `https://`.
4. Setelah HTTPS normal, buka `.env` dan aktifkan cookie aman bila ingin:

   ```dotenv
   SESSION_SECURE_COOKIE=true
   ```

   Jangan aktifkan sebelum SSL benar-benar jalan, karena login bisa gagal.
5. Jalankan `php artisan optimize:clear` lalu `php artisan optimize` setelah mengubah `.env`.

## 11. Checklist pengujian setelah online

Lakukan berurutan, jangan menganggap selesai sebelum semua lolos:

- [ ] `https://domain-anda.sch.id` menampilkan katalog dengan 24 sampul.
- [ ] `https://domain-anda.sch.id/.env` menghasilkan 404/Forbidden, bukan isi file.
- [ ] Login petugas `petugas@sekolah.test` / `password123` berhasil dan diarahkan ke `/admin/peminjaman`.
- [ ] Login siswa dengan NIS `2026001` / `password123` berhasil dan diarahkan ke `/siswa`.
- [ ] Cerita buku terlihat untuk siswa yang login, tetapi terkunci untuk tamu dan petugas.
- [ ] Menu **Buku** menampilkan 24 judul; tambah/ubah buku berhasil dan sampul baru tampil.
- [ ] Ajukan peminjaman sebagai siswa, lalu verifikasi/acc dari petugas.
- [ ] Ajukan pengembalian sebagai siswa, lalu verifikasi petugas; stok bertambah dan denda terhitung.
- [ ] Halaman **Laporan** dapat difilter tanggal dan dicetak.
- [ ] Tidak ada halaman error 500 dan tidak ada CSS/JS yang gagal dimuat (cek Console browser).
- [ ] Logo sekolah dan ilustrasi login tampil.
- [ ] **Ganti kata sandi akun contoh** (petugas dan siswa) karena data lokal ikut terekspor. Akun contoh ini hanya untuk demonstrasi.

## 12. Mengapa situs tetap online saat laptop mati

Aplikasi berjalan di server hosting, bukan di laptop. Setelah file diunggah dan database diimpor:

- PHP, web server, dan MySQL dijalankan oleh hosting 24/7.
- Browser pengunjung menghubungi domain, bukan komputer Anda.
- Laptop hanya dipakai untuk mengubah kode. Setelah perubahan diunggah ke hosting, situs memakai versi baru.
- Tidak ada ketergantungan pada XAMPP/Laragon, `php artisan serve`, atau IP lokal.

Yang tetap perlu dilakukan: perpanjangan hosting/domain setiap tahun dan pencadangan database secara berkala.

## 13. Perawatan rutin

1. **Backup**: cPanel → Backup Wizard, atau ekspor database lewat phpMyAdmin minimal sebulan sekali. Simpan juga folder `storage/app/public/sampul`.
2. **Update**: untuk perubahan kode, unggah file yang berubah lalu jalankan `php artisan optimize:clear` dan `php artisan optimize`. Jika ada migration baru, jalankan `php artisan migrate`.
3. **Log**: cek `storage/logs/laravel.log` bila ada error. Jangan biarkan `APP_DEBUG=true`.
4. **Akun**: buat akun petugas nyata, lalu hapus/ubah akun contoh `petugas@sekolah.test` dan akun siswa contoh yang tidak dipakai.

## 14. Troubleshooting umum

| Gejala | Penyebab & solusi |
|---|---|
| Halaman 500 tanpa pesan | Cek `storage/logs/laravel.log`. Biasanya permission `storage/`/`bootstrap/cache`, `APP_KEY` kosong, atau ekstensi PHP kurang. |
| “SQLSTATE[HY000] [1045] Access denied” | `DB_USERNAME`/`DB_PASSWORD` salah, atau user belum ditambahkan ke database dengan All Privileges. |
| “Unknown database” | `DB_DATABASE` harus nama lengkap dengan prefix cPanel. |
| Tampilan polos tanpa CSS | `public/build` tidak ikut terunggah, atau `npm run build` belum dijalankan. |
| Sampul 404 | `php artisan storage:link` belum dijalankan, atau hosting tidak mengizinkan symlink. |
| Error 419 saat login | Cookie/session gagal. Pastikan `APP_URL` benar, `SESSION_DRIVER=database`, tabel `sessions` ada, dan `SESSION_SECURE_COOKIE` tidak dipaksa sebelum HTTPS. |
| Login berhasil lalu kembali ke halaman login | `APP_URL`/domain tidak cocok atau `SESSION_DOMAIN` salah. Biarkan `SESSION_DOMAIN=null`. |
| Error “Class not found” | `vendor/` tidak lengkap. Jalankan `composer install --no-dev --optimize-autoloader`. |
| Perubahan `.env` tidak berpengaruh | Jalankan `php artisan optimize:clear`. |
| Halaman terbuka tetapi data kosong | Impor SQL gagal sebagian. Cek jumlah baris `buku`, `anggota`, `peminjaman` di phpMyAdmin. |
| `/.env` bisa dibuka | Document root belum ke `public` dan `.htaccess` root tidak aktif. Perbaiki segera sebelum situs dipakai. |

## 15. Berkas yang tidak boleh diunggah ke GitHub

- `.env` dan `.env.backup`
- `vendor/` dan `node_modules/`
- `public/build/` (hasil build, dibuat ulang dengan `npm run build`)
- File SQL ekspor (`database/sql/*.sql`) sengaja masuk `.gitignore` karena berisi hash kata sandi pengguna. Simpan salinannya di laptop/backup pribadi, dan jangan letakkan di ruang web hosting.
- Log dan berkas backup

---

Ekspor database: `database/sql/perpustakaan-sekolah-hazwan.sql` (31,6 KB, sudah diuji impor ulang ke database kosong: jumlah baris dan checksum keenam tabel data identik dengan database lokal, 3 foreign key terbentuk).
