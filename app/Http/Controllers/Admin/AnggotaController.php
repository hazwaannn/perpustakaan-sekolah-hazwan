<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $anggota = Anggota::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $like = '%'.$cari.'%';

                $query->where(function ($query) use ($like) {
                    $query->where('nama', 'like', $like)
                        ->orWhere('nis', 'like', $like)
                        ->orWhere('kelas', 'like', $like);
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.anggota.index', compact('anggota', 'cari'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Anggota::create($data);

        return redirect()->route('admin.anggota.index')->with('sukses', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $this->validasi($request, $anggota->id);

        $anggota->update($data);

        return redirect()->route('admin.anggota.index')->with('sukses', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->peminjaman()->exists()) {
            return back()->with('galat', 'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $anggota->delete();

        return back()->with('sukses', 'Anggota berhasil dihapus.');
    }

    private function validasi(Request $request, ?int $id = null): array
    {
        $aturanNis = $id === null
            ? ['required', 'string', 'max:20', 'unique:anggota,nis']
            : ['required', 'string', 'max:20', Rule::unique('anggota', 'nis')->ignore($id)];

        return $request->validate([
            'nis' => $aturanNis,
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:50'],
            'no_hp' => ['required', 'regex:/^08[0-9]{10}$/'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah digunakan.',
            'nama.required' => 'Nama anggota wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan diikuti 10 digit angka.',
            'status.required' => 'Status wajib dipilih.',
        ]);
    }
}
