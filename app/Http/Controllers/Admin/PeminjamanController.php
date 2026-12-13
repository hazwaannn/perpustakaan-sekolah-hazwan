<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = $request->query('status');
        $hariIni = today()->toDateString();

        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->when($status === 'dipinjam', fn ($query) => $query->where('status', 'dipinjam')->whereDate('tgl_jatuh_tempo', '>=', $hariIni)->whereNull('tgl_diajukan_kembali'))
            ->when($status === 'menunggu', fn ($query) => $query->where('status', 'dipinjam')->whereNotNull('tgl_diajukan_kembali'))
            ->when($status === 'terlambat', fn ($query) => $query->where('status', 'dipinjam')->whereDate('tgl_jatuh_tempo', '<', $hariIni))
            ->when($status === 'dikembalikan', fn ($query) => $query->where('status', 'dikembalikan'))
            ->when($cari !== '', fn ($query) => $query->whereHas('anggota', fn ($q) => $q->where('nama', 'like', '%'.$cari.'%')))
            ->orderByDesc('tgl_pinjam')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.peminjaman.index', compact('peminjaman', 'cari', 'status'));
    }

    public function laporan(Request $request)
    {
        $filter = $request->validate([
            'tanggal_awal' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_awal'],
        ], [
            'tanggal_awal.date' => 'Tanggal awal tidak valid.',
            'tanggal_akhir.date' => 'Tanggal akhir tidak valid.',
            'tanggal_akhir.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $awal = $filter['tanggal_awal'] ?? today()->startOfMonth()->toDateString();
        $akhir = $filter['tanggal_akhir'] ?? today()->toDateString();

        $peminjaman = Peminjaman::with(['anggota', 'buku'])
            ->whereBetween('tgl_pinjam', [$awal, $akhir])
            ->orderBy('tgl_pinjam')
            ->orderBy('id')
            ->get();

        $ringkasan = [
            'total' => $peminjaman->count(),
            'aktif' => $peminjaman->where('status', 'dipinjam')->count(),
            'selesai' => $peminjaman->where('status', 'dikembalikan')->count(),
            'terlambat' => $peminjaman->filter(fn ($item) => $item->terlambat)->count(),
            'denda' => $peminjaman->where('status', 'dikembalikan')->sum('denda'),
        ];

        return view('admin.peminjaman.laporan', compact('peminjaman', 'awal', 'akhir', 'ringkasan'));
    }

    public function create()
    {
        $anggota = Anggota::where('status', 'aktif')->orderBy('nama')->get(['id', 'nama', 'kelas']);
        $buku = Buku::where('stok', '>', 0)->orderBy('judul')->get(['id', 'judul', 'kode_buku', 'stok']);

        $pinjamanAktif = Peminjaman::where('status', 'dipinjam')
            ->selectRaw('anggota_id, COUNT(*) as total')
            ->groupBy('anggota_id')
            ->pluck('total', 'anggota_id');

        return view('admin.peminjaman.create', compact('anggota', 'buku', 'pinjamanAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id'],
            'buku_id' => ['required', 'exists:buku,id'],
        ], [
            'anggota_id.required' => 'Anggota wajib dipilih.',
            'anggota_id.exists' => 'Anggota tidak ditemukan.',
            'buku_id.required' => 'Buku wajib dipilih.',
            'buku_id.exists' => 'Buku tidak ditemukan.',
        ]);

        DB::transaction(function () use ($data) {
            $anggota = Anggota::lockForUpdate()->findOrFail($data['anggota_id']);
            $buku = Buku::lockForUpdate()->findOrFail($data['buku_id']);
            $hariIni = today();

            if ($anggota->status !== 'aktif') {
                throw ValidationException::withMessages([
                    'anggota_id' => 'Anggota tidak aktif dan tidak dapat meminjam.',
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
                    'anggota_id' => 'Anggota sudah memiliki 3 pinjaman aktif.',
                ]);
            }

            $judulSama = Peminjaman::where('anggota_id', $anggota->id)
                ->where('buku_id', $buku->id)
                ->where('status', 'dipinjam')
                ->lockForUpdate()
                ->exists();

            if ($judulSama) {
                throw ValidationException::withMessages([
                    'buku_id' => 'Anggota masih meminjam judul buku ini.',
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

        return redirect()->route('admin.peminjaman.index')
            ->with('sukses', 'Peminjaman berhasil dicatat. Jatuh tempo 7 hari dari hari ini.');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        $denda = 0;
        $this->selesaikanPengembalian($peminjaman, $denda);

        return back()->with('sukses', $this->pesanPengembalian($denda));
    }

    public function verifikasi(Peminjaman $peminjaman)
    {
        $denda = 0;

        DB::transaction(function () use ($peminjaman) {
            $data = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($data->status !== 'dipinjam' || $data->tgl_diajukan_kembali === null) {
                throw ValidationException::withMessages([
                    'status' => 'Pengajuan pengembalian tidak ditemukan atau sudah diproses.',
                ]);
            }
        });

        $this->selesaikanPengembalian($peminjaman, $denda);

        return back()->with('sukses', 'Pengembalian diverifikasi. '.$this->pesanPengembalian($denda));
    }

    private function selesaikanPengembalian(Peminjaman $peminjaman, int &$denda): void
    {
        DB::transaction(function () use (&$denda, $peminjaman) {
            $data = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($data->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'status' => 'Peminjaman ini sudah dikembalikan.',
                ]);
            }

            $hariIni = today();
            $selisih = (int) $data->tgl_jatuh_tempo->diffInDays($hariIni, false);
            $hariTerlambat = max(0, $selisih);
            $denda = $hariTerlambat * 1000;

            $data->update([
                'tgl_kembali' => $hariIni->toDateString(),
                'tgl_diajukan_kembali' => null,
                'status' => 'dikembalikan',
                'denda' => $denda,
            ]);

            $data->buku()->increment('stok');
        });
    }

    private function pesanPengembalian(int $denda): string
    {
        return $denda > 0
            ? 'Buku dikembalikan. Denda keterlambatan Rp'.number_format($denda, 0, ',', '.').'.'
            : 'Buku dikembalikan tepat waktu. Tidak ada denda.';
    }

    public function perpanjang(Peminjaman $peminjaman)
    {
        $jatuhTempoBaru = null;

        DB::transaction(function () use (&$jatuhTempoBaru, $peminjaman) {
            $data = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);

            if ($data->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'tgl_jatuh_tempo' => 'Hanya pinjaman yang masih dipinjam yang dapat diperpanjang.',
                ]);
            }

            if ($data->tgl_jatuh_tempo->lt(today())) {
                throw ValidationException::withMessages([
                    'tgl_jatuh_tempo' => 'Pinjaman sudah terlambat dan tidak dapat diperpanjang.',
                ]);
            }

            $jatuhTempoAwal = $data->tgl_pinjam->copy()->addDays(7);

            if (! $data->tgl_jatuh_tempo->equalTo($jatuhTempoAwal)) {
                throw ValidationException::withMessages([
                    'tgl_jatuh_tempo' => 'Perpanjangan hanya dapat dilakukan satu kali.',
                ]);
            }

            $jatuhTempoBaru = $data->tgl_jatuh_tempo->copy()->addDays(7)->toDateString();

            $data->update([
                'tgl_jatuh_tempo' => $jatuhTempoBaru,
            ]);
        });

        return back()->with('sukses', 'Jatuh tempo diperpanjang 7 hari menjadi '.
            Carbon::parse($jatuhTempoBaru)->format('d/m/Y').'.');
    }
}
