@props([
    'icon' => 'book-open',
    'judul' => 'Belum ada data',
    'deskripsi' => null,
])

<div class="empty-state" {{ $attributes }}>
    <span class="empty-icon" aria-hidden="true"><i data-lucide="{{ $icon }}"></i></span>
    <div>
        <h3>{{ $judul }}</h3>
        @if ($deskripsi)<p>{{ $deskripsi }}</p>@endif
        @isset($action)
            <div class="empty-action">{{ $action }}</div>
        @endisset
    </div>
</div>
