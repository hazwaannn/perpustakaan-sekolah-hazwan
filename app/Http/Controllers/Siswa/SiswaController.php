<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SiswaController extends Controller
{
    private function siswa(): \App\Models\Anggota
    {
        return Auth::guard('siswa')->user();
    }

    public function dashboard()
    {
        $siswa = $this->siswa();

        $pinjaman = $siswa->peminjaman()
            ->with('buku')
            ->orderByDesc('tgl_pinjam')
            ->orderByDesc('id')
            ->get();

        $ringkasan = [
            'dipinjam' => $pinjaman->where('status', 'dipinjam')->count(),
            'menunggu' => $pinjaman->where('menungguVerifikasi', true)->count(),
            'terlambat' => $pinjaman->filter(fn ($item) => $item->terlambat)->count(),
            'selesai' => $pinjaman->where('status', 'dikembalikan')->count(),
            'denda' => $pinjaman->where('status', 'dikembalikan')->sum('denda'),
            'dendaFormat' => 'Rp'.number_format($pinjaman->where('status', 'dikembalikan')->sum('denda'), 0, ',', '.'),
        ];

        $terbaru = $pinjaman->take(5);

        return view('siswa.dashboard', compact('siswa', 'ringkasan', 'terbaru'));
    }

    public function riwayat(Request $request)
    {
        $siswa = $this->siswa();
        $status = $request->query('status');
        $cari = trim((string) $request->query('q', ''));
        $hariIni = today()->toDateString();

        $peminjaman = $siswa->peminjaman()
            ->with('buku')
            ->when($status === 'dipinjam', fn ($query) => $query->where('status', 'dipinjam')->whereNull('tgl_diajukan_kembali'))
            ->when($status === 'menunggu', fn ($query) => $query->where('status', 'dipinjam')->whereNotNull('tgl_diajukan_kembali'))
            ->when($status === 'terlambat', fn ($query) => $query->where('status', 'dipinjam')->whereDate('tgl_jatuh_tempo', '<', $hariIni))
            ->when($status === 'dikembalikan', fn ($query) => $query->where('status', 'dikembalikan'))
            ->when($cari !== '', fn ($query) => $query->whereHas('buku', fn ($q) => $q->where('judul', 'like', '%'.$cari.'%')))
            ->orderByDesc('tgl_pinjam')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        return view('siswa.riwayat', compact('peminjaman', 'status', 'cari'));
    }

    public function create()
    {
        $siswa = $this->siswa();

        $buku = Buku::with('kategori')
            ->where('stok', '>', 0)
            ->whereDoesntHave('peminjaman', function ($query) use ($siswa) {
                $query->where('anggota_id', $siswa->id)->where('status', 'dipinjam');
            })
            ->orderBy('judul')
            ->get(['id', 'judul', 'kode_buku', 'penulis', 'stok', 'sampul', 'kategori_id']);

        $jumlahAktif = $siswa->peminjaman()->where('status', 'dipinjam')->count();

        return view('siswa.pinjam', compact('buku', 'jumlahAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buku_id' => ['required', 'exists:buku,id'],
        ], [
            'buku_id.required' => 'Buku wajib dipilih.',
            'buku_id.exists' => 'Buku tidak ditemukan.',
        ]);

        $siswa = $this->siswa();

        DB::transaction(function () use ($data, $siswa) {
            $anggota = \App\Models\Anggota::lockForUpdate()->findOrFail($siswa->id);
            $buku = Buku::lockForUpdate()->findOrFail($data['buku_id']);
            $hariIni = today();

            if ($anggota->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'buku_id' => 'Akun Anda tidak aktif. Hubungi petugas perpustakaan.',
                ]);
            }

            if ($buku->stok <= 0) {
                throw ValidationException::withMessages([
                    'buku_id' => 'Stok buku tidak tersedia.',
                ]);
            }

            $jumlahAktif = Peminjaman::where('anggota_id', $anggota->id)
                ->where('status', 'dipinjam')
                ->lockForUpdate()
                ->count();

            if ($jumlahAktif >= 3) {
                throw ValidationException::withMessages([
                    'buku_id' => 'Anda sudah memiliki 3 pinjaman aktif. Kembalikan buku terlebih dahulu.',
                ]);
            }

            $judulSama = Peminjaman::where('anggota_id', $anggota->id)
                ->where('buku_id', $buku->id)
                ->where('status', 'dipinjam')
                ->lockForUpdate()
                ->exists();

            if ($judulSama) {
                throw ValidationException::withMessages([
                    'buku_id' => 'Anda masih meminjam judul buku ini.',
                ]);
            }

            Peminjaman::create([
                'anggota_id' => $anggota->id,
                'buku_id' => $buku->id,
                'tgl_pinjam' => $hariIni->toDateString(),
                'tgl_jatuh_tempo' => $hariIni->copy()->addDays(7)->toDateString(),
                'status' => 'dipinjam',
                'denda' => 0,
            ]);

            $buku->decrement('stok');
        });

        return redirect()->route('siswa.dashboard')
            ->with('sukses', 'Buku berhasil dipinjam. Jatuh tempo 7 hari dari hari ini.');
    }

    public function ajukanKembali(Peminjaman $peminjaman)
    {
        $this->milikSiswa($peminjaman);

        DB::transaction(function () use ($peminjaman) {
            $data = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($data->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman ini sudah selesai.',
                ]);
            }

            if ($data->tgl_diajukan_kembali !== null) {
                throw ValidationException::withMessages([
                    'status' => 'Pengembalian sudah diajukan. Menunggu verifikasi petugas.',
                ]);
            }

            $data->update(['tgl_diajukan_kembali' => today()->toDateString()]);
        });

        return back()->with('sukses', 'Pengembalian diajukan. Silakan serahkan buku ke petugas untuk diverifikasi.');
    }

    public function batalkanPengajuan(Peminjaman $peminjaman)
    {
        $this->milikSiswa($peminjaman);

        DB::transaction(function () use ($peminjaman) {
            $data = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($data->status !== 'dipinjam' || $data->tgl_diajukan_kembali === null) {
                throw ValidationException::withMessages([
                    'status' => 'Tidak ada pengajuan pengembalian untuk dibatalkan.',
                ]);
            }

            $data->update(['tgl_diajukan_kembali' => null]);
        });

        return back()->with('sukses', 'Pengajuan pengembalian dibatalkan.');
    }

    private function milikSiswa(Peminjaman $peminjaman): void
    {
        if ($peminjaman->anggota_id !== $this->siswa()->id) {
            abort(403, 'Anda tidak memiliki akses ke peminjaman ini.');
        }
    }
}
