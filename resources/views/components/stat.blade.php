@props([
    'label',
    'nilai',
    'petunjuk' => null,
    'icon' => null,
    'utama' => false,
])

<div class="stat {{ $utama ? 'stat--utama' : '' }}">
    <div class="stat-top">
        @if ($icon)<i data-lucide="{{ $icon }}" aria-hidden="true"></i>@endif
        <span>{{ $label }}</span>
    </div>
    <strong class="stat-value">{{ $nilai }}</strong>
    @if ($petunjuk)<p class="stat-hint">{{ $petunjuk }}</p>@endif
</div>
