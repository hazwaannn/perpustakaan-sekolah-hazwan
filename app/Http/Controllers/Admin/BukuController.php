<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $buku = Buku::with('kategori')
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%'.$cari.'%';

                $query->where(function ($query) use ($like) {
                    $query->where('judul', 'like', $like)
                        ->orWhere('penulis', 'like', $like)
                        ->orWhere('kode_buku', 'like', $like);
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.buku.index', compact('buku', 'cari'));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama')->pluck('nama', 'id');

        return view('admin.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['sampul'] = $this->simpanSampul($request);

        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        return redirect()->route('katalog.show', $buku);
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama')->pluck('nama', 'id');

        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $this->validasi($request, $buku->id);
        unset($data['sampul']);

        if ($request->hasFile('sampul')) {
            if ($buku->sampul) {
                Storage::disk('public')->delete($buku->sampul);
            }

            $data['sampul'] = $this->simpanSampul($request);
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('sukses', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->exists()) {
            return back()->with('galat', 'Buku tidak dapat dihapus karena sudah pernah dipinjam.');
        }

        Storage::disk('public')->delete($buku->sampul);
        $buku->delete();

        return back()->with('sukses', 'Buku berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $aturanKodeBuku = $id === null
            ? ['required', 'string', 'max:20', 'unique:buku,kode_buku']
            : ['required', 'string', 'max:20', Rule::unique('buku', 'kode_buku')->ignore($id)];

        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_buku' => $aturanKodeBuku,
            'judul' => ['required', 'string', 'max:200'],
            'penulis' => ['required', 'string', 'max:100'],
            'penerbit' => ['required', 'string', 'max:100'],
            'tahun_terbit' => ['required', 'digits:4', 'lte:'.date('Y')],
            'stok' => ['required', 'integer', 'min:0'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'cerita' => ['nullable', 'string', 'max:5000'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kode_buku.required' => 'Kode buku wajib diisi.',
            'kode_buku.unique' => 'Kode buku sudah digunakan.',
            'judul.required' => 'Judul buku wajib diisi.',
            'penulis.required' => 'Penulis wajib diisi.',
            'penerbit.required' => 'Penerbit wajib diisi.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.digits' => 'Tahun terbit harus 4 digit.',
            'tahun_terbit.lte' => 'Tahun terbit tidak boleh lebih dari tahun berjalan.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'sampul.image' => 'Sampul harus berupa gambar.',
            'sampul.mimes' => 'Sampul harus berformat JPG atau PNG.',
            'sampul.max' => 'Ukuran sampul maksimal 2 MB.',
            'cerita.string' => 'Cerita harus berupa teks.',
            'cerita.max' => 'Cerita maksimal 5000 karakter.',
        ]);
    }

    private function simpanSampul(Request $request): ?string
    {
        return $request->hasFile('sampul')
            ? $request->file('sampul')->store('sampul', 'public')
            : null;
    }
}
