<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $kategoriId = $request->integer('kategori');

        $buku = Buku::with('kategori')
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%'.$cari.'%';

                $query->where(function ($query) use ($like) {
                    $query->where('judul', 'like', $like)
                        ->orWhere('penulis', 'like', $like)
                        ->orWhere('kode_buku', 'like', $like);
                });
            })
            ->when($kategoriId > 0, fn ($query) => $query->where('kategori_id', $kategoriId))
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $kategori = Kategori::withCount('buku')->orderBy('nama')->get(['id', 'nama']);

        return view('katalog.index', compact('buku', 'kategori', 'cari', 'kategoriId'));
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');

        // Cerita hanya dikirim ke view bila pembaca login sebagai siswa.
        $bolehBacaCerita = Auth::guard('siswa')->check();
        $petugasMasuk = Auth::guard('web')->check();
        $cerita = $bolehBacaCerita ? $buku->cerita : null;

        if (! $bolehBacaCerita) {
            unset($buku->cerita);
        }

        return view('katalog.show', compact('buku', 'bolehBacaCerita', 'petugasMasuk', 'cerita'));
    }
}
