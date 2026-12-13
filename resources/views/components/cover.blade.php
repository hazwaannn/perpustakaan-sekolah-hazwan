@props(['buku', 'ukuran' => 'kartu'])

@php
    $namaKategori = $buku->kategori?->nama ?? 'Umum';
    $tone = match ($namaKategori) {
        'Fiksi' => 'navy',
        'Nonfiksi' => 'gold',
        'Sains' => 'sand',
        'Sejarah' => 'ink',
        'Agama' => 'soft',
        'Pelajaran' => 'navy',
        default => 'sand',
    };
@endphp

<div class="cover {{ $ukuran === 'kecil' ? 'cover--kecil' : '' }} {{ $ukuran === 'detail' ? 'cover--detail' : '' }}">
    @if ($buku->sampul)
        <img class="cover-img" src="{{ asset('storage/'.$buku->sampul) }}"
             alt="Sampul {{ $buku->judul }}" loading="lazy">
    @else
        <div class="cover-typo cover-typo--{{ $tone }}" role="img"
             aria-label="Sampul {{ $buku->judul }} oleh {{ $buku->penulis }}">
            <span class="cover-kode">{{ $buku->kode_buku }}</span>
            <span class="cover-judul">{{ $buku->judul }}</span>
            <span class="cover-penulis">{{ $buku->penulis }}</span>
        </div>
    @endif
</div>
