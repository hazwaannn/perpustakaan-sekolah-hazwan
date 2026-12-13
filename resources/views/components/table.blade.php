@props([
    'empty' => false,
    'emptyJudul' => 'Belum ada data',
    'emptyDeskripsi' => null,
    'emptyIcon' => 'inbox',
])

<div class="table-card" {{ $attributes }}>
    @if ($empty)
        <x-empty-state :icon="$emptyIcon" :judul="$emptyJudul" :deskripsi="$emptyDeskripsi">
            @isset($action)
                <x-slot:action>{{ $action }}</x-slot:action>
            @endisset
        </x-empty-state>
    @else
        <p class="scroll-hint"><i data-lucide="move-horizontal" aria-hidden="true"></i> Geser untuk melihat semua kolom.</p>
        <div class="table-scroll">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="table-foot">{{ $footer }}</div>
        @endisset
    @endif
</div>
