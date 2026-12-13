<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tgl_pinjam',
        'tgl_jatuh_tempo',
        'tgl_kembali',
        'tgl_diajukan_kembali',
        'status',
        'denda',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pinjam' => 'date:Y-m-d',
            'tgl_jatuh_tempo' => 'date:Y-m-d',
            'tgl_kembali' => 'date:Y-m-d',
            'tgl_diajukan_kembali' => 'date:Y-m-d',
            'denda' => 'integer',
        ];
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function getTerlambatAttribute(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tgl_jatuh_tempo !== null
            && $this->tgl_jatuh_tempo->lt(today());
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->terlambat) {
            return 'Terlambat';
        }

        return $this->status === 'dikembalikan' ? 'Dikembalikan' : 'Dipinjam';
    }

    public function getStatusClassAttribute(): string
    {
        if ($this->terlambat) {
            return 'badge-danger';
        }

        return $this->status === 'dikembalikan' ? 'badge-success' : 'badge-warning';
    }

    public function getDendaFormatAttribute(): string
    {
        return 'Rp'.number_format($this->denda, 0, ',', '.');
    }

    public function getMenungguVerifikasiAttribute(): bool
    {
        return $this->status === 'dipinjam' && $this->tgl_diajukan_kembali !== null;
    }

    public function getBisaDiperpanjangAttribute(): bool
    {
        if ($this->status !== 'dipinjam' || ! $this->tgl_pinjam || ! $this->tgl_jatuh_tempo) {
            return false;
        }

        if ($this->tgl_jatuh_tempo->lt(today())) {
            return false;
        }

        return $this->tgl_jatuh_tempo->equalTo($this->tgl_pinjam->copy()->addDays(7));
    }

    public function getSudahDiperpanjangAttribute(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tgl_pinjam
            && $this->tgl_jatuh_tempo
            && $this->tgl_jatuh_tempo->gt($this->tgl_pinjam->copy()->addDays(7));
    }
}
