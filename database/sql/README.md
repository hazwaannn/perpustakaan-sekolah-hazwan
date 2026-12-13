# Ekspor database

`perpustakaan-sekolah-hazwan.sql` adalah ekspor database lokal `db_perpustakaan1_hzwan` untuk diimpor ke MySQL hosting. File ini **tidak di-commit** ke Git karena berisi hash kata sandi pengguna (lihat `.gitignore`).

Isi file:

- Struktur 13 tabel (`users`, `kategori`, `buku`, `anggota`, `peminjaman`, `migrations`, dan tabel pendukung Laravel).
- Data `users`, `kategori`, `buku`, `anggota`, `peminjaman`, dan `migrations`.
- Tabel `sessions`, `cache`, `jobs`, dan sejenisnya dibuat kosong.
- 3 foreign key tetap terpasang.

Hasil uji: impor ulang ke database kosong menghasilkan jumlah baris dan checksum tabel data yang sama dengan database lokal.

## Membuat ulang file ini

Dari folder proyek, dengan MySQL/MariaDB berjalan:

```powershell
& C:\xampp\mysql\bin\mysqldump.exe --host=127.0.0.1 --port=3306 --user=root `
  --default-character-set=utf8mb4 --no-tablespaces --skip-add-locks `
  --single-transaction --no-data --result-file=database\sql\_schema.sql db_perpustakaan1_hzwan

& C:\xampp\mysql\bin\mysqldump.exe --host=127.0.0.1 --port=3306 --user=root `
  --default-character-set=utf8mb4 --no-tablespaces --skip-add-locks `
  --single-transaction --no-create-info --complete-insert --skip-extended-insert `
  --result-file=database\sql\_data.sql db_perpustakaan1_hzwan `
  users kategori buku anggota peminjaman migrations
```

Gabungkan `_schema.sql` dan `_data.sql` secara biner (jangan lewat editor teks agar karakter UTF-8 seperti “–” tidak rusak), lalu impor dengan `--default-character-set=utf8mb4`.

Panduan lengkap: [DEPLOYMENT.md](../DEPLOYMENT.md).
