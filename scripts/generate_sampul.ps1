Add-Type -AssemblyName System.Drawing

$root = Split-Path -Parent $PSScriptRoot
$out = Join-Path $root 'storage\app\public\sampul'
New-Item -ItemType Directory -Force -Path $out | Out-Null

$books = @(
    @{ Kode = 'B001'; Judul = 'Laskar Pelangi'; Penulis = 'Andrea Hirata'; Kategori = 'Fiksi' },
    @{ Kode = 'B002'; Judul = 'Sang Pemimpi'; Penulis = 'Andrea Hirata'; Kategori = 'Fiksi' },
    @{ Kode = 'B003'; Judul = 'Negeri 5 Menara'; Penulis = 'Ahmad Fuadi'; Kategori = 'Fiksi' },
    @{ Kode = 'B004'; Judul = 'Bumi Manusia'; Penulis = 'Pramoedya A. Toer'; Kategori = 'Fiksi' },
    @{ Kode = 'B005'; Judul = 'Habibie & Ainun'; Penulis = 'B. J. Habibie'; Kategori = 'Nonfiksi' },
    @{ Kode = 'B006'; Judul = 'Atomic Habits'; Penulis = 'James Clear'; Kategori = 'Nonfiksi' },
    @{ Kode = 'B007'; Judul = 'Sains untuk Anak'; Penulis = 'Rina Wijaya'; Kategori = 'Sains' },
    @{ Kode = 'B008'; Judul = 'Ensiklopedia Alam'; Penulis = 'Tim Redaksi'; Kategori = 'Sains' },
    @{ Kode = 'B009'; Judul = 'Sejarah Indonesia'; Penulis = 'J. Isdarma'; Kategori = 'Sejarah' },
    @{ Kode = 'B010'; Judul = 'Perjuangan Kemerdekaan'; Penulis = 'Sukarni'; Kategori = 'Sejarah' },
    @{ Kode = 'B011'; Judul = "Al-Qur'an Terjemahan"; Penulis = 'Kementerian Agama'; Kategori = 'Agama' },
    @{ Kode = 'B012'; Judul = 'Rukun Iman dan Rukun Islam'; Penulis = 'Umar Nasuha'; Kategori = 'Agama' },
    @{ Kode = 'B013'; Judul = 'Hujan'; Penulis = 'Tere Liye'; Kategori = 'Fiksi' },
    @{ Kode = 'B014'; Judul = 'Rindu'; Penulis = 'Tere Liye'; Kategori = 'Fiksi' },
    @{ Kode = 'B015'; Judul = 'Matematika SMA Kelas XI'; Penulis = 'Kementerian Pendidikan'; Kategori = 'Sains' }
)

$krem = [System.Drawing.Color]::FromArgb(0xF6, 0xF2, 0xE9)
$putih = [System.Drawing.Color]::FromArgb(0xFF, 0xFF, 0xFF)
$hitam = [System.Drawing.Color]::FromArgb(0x1E, 0x1D, 0x1A)
$abu = [System.Drawing.Color]::FromArgb(0x77, 0x72, 0x6A)
$abuMuda = [System.Drawing.Color]::FromArgb(0xDD, 0xD6, 0xC9)

function Wrap-Text {
    param(
        [System.Drawing.Graphics] $Graphics,
        [string] $Text,
        [System.Drawing.Font] $Font,
        [int] $MaxWidth
    )

    $lines = New-Object System.Collections.Generic.List[string]
    $current = ''

    foreach ($word in $Text.Split(' ')) {
        $test = if ($current) { "$current $word" } else { $word }
        if ($Graphics.MeasureString($test, $Font).Width -gt $MaxWidth -and $current) {
            $lines.Add($current)
            $current = $word
        } else {
            $current = $test
        }
    }

    if ($current) { $lines.Add($current) }
    return $lines
}

foreach ($book in $books) {
    $bitmap = New-Object System.Drawing.Bitmap(600, 800)
    $g = [System.Drawing.Graphics]::FromImage($bitmap)
    $g.Clear($krem)
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit

    $fontKecil = New-Object System.Drawing.Font('Arial', 13, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
    $fontKategori = New-Object System.Drawing.Font('Arial', 12, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
    $ukuranJudul = if ($book.Judul.Length -gt 26) { 27 } elseif ($book.Judul.Length -gt 18) { 31 } else { 36 }
    $fontJudul = New-Object System.Drawing.Font('Georgia', $ukuranJudul, [System.Drawing.FontStyle]::Bold, [System.Drawing.GraphicsUnit]::Pixel)
    $fontPenulis = New-Object System.Drawing.Font('Arial', 17, [System.Drawing.FontStyle]::Regular, [System.Drawing.GraphicsUnit]::Pixel)

    $brushHitam = New-Object System.Drawing.SolidBrush($hitam)
    $brushAbu = New-Object System.Drawing.SolidBrush($abu)
    $penHitam = New-Object System.Drawing.Pen($hitam, 3)
    $penHalus = New-Object System.Drawing.Pen($abuMuda, 2)

    $g.DrawRectangle($penHitam, 28, 28, 544, 744)
    $g.DrawLine($penHitam, 60, 96, 540, 96)
    $g.DrawLine($penHalus, 60, 690, 540, 690)

    $g.DrawString('PERPUSTAKAAN SEKOLAH', $fontKecil, $brushAbu, 60, 55)
    $formatKanan = New-Object System.Drawing.StringFormat
    $formatKanan.Alignment = [System.Drawing.StringAlignment]::Far
    $g.DrawString($book.Kode, $fontKecil, $brushHitam, [System.Drawing.RectangleF]::new(60, 53, 480, 26), $formatKanan)

    $g.DrawString($book.Kategori.ToUpper(), $fontKategori, $brushAbu, 60, 118)

    switch ($book.Kategori) {
        'Fiksi' {
            for ($i = 0; $i -lt 3; $i++) {
                $r = 42 + ($i * 28)
                $g.DrawEllipse($penHalus, 300 - $r, 225 - $r, 2 * $r, 2 * $r)
            }
        }
        'Nonfiksi' {
            for ($i = 0; $i -lt 4; $i++) {
                $g.DrawRectangle($penHalus, 125 + ($i * 88), 175, 66, 100)
            }
        }
        'Sains' {
            $g.DrawEllipse($penHalus, 230, 175, 140, 140)
            $g.DrawEllipse($penHalus, 265, 210, 70, 70)
            $g.DrawLine($penHalus, 160, 245, 230, 245)
            $g.DrawLine($penHalus, 370, 245, 440, 245)
        }
        'Sejarah' {
            foreach ($x in 140, 220, 300, 380) {
                $g.DrawRectangle($penHalus, $x, 175, 42, 120)
            }
            $g.DrawLine($penHalus, 125, 300, 435, 300)
        }
        'Agama' {
            $g.DrawArc($penHalus, 190, 165, 220, 150, 180, 180)
            $g.DrawLine($penHalus, 190, 240, 190, 305)
            $g.DrawLine($penHalus, 410, 240, 410, 305)
            $g.DrawLine($penHalus, 170, 305, 430, 305)
        }
    }

    $garisJudul = Wrap-Text -Graphics $g -Text $book.Judul -Font $fontJudul -MaxWidth 480
    $y = 340
    foreach ($baris in $garisJudul) {
        $g.DrawString($baris, $fontJudul, $brushHitam, 60, $y)
        $y += 44
    }

    $g.DrawString($book.Penulis, $fontPenulis, $brushAbu, 60, 635)
    $g.DrawString('KOLEKSI PERPUSTAKAAN', $fontKecil, $brushAbu, 60, 712)

    $path = Join-Path $out ($book.Kode + '.png')
    $bitmap.Save($path, [System.Drawing.Imaging.ImageFormat]::Png)

    $fontKecil.Dispose()
    $fontKategori.Dispose()
    $fontJudul.Dispose()
    $fontPenulis.Dispose()
    $brushHitam.Dispose()
    $brushAbu.Dispose()
    $penHitam.Dispose()
    $penHalus.Dispose()
    $g.Dispose()
    $bitmap.Dispose()
}

Write-Output "Sampul berhasil dibuat di $out"
