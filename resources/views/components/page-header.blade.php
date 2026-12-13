@props(['eyebrow' => null, 'judul', 'deskripsi' => null])

<div class="page-head">
    <div>
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1>{{ $judul }}</h1>
        @if ($deskripsi)<p class="page-head-desc">{{ $deskripsi }}</p>@endif
    </div>

    @isset($actions)
        <div class="page-head-actions">{{ $actions }}</div>
    @endisset
</div>
