@props([
    'href',
    'label',
    'icon',
    'aktif' => false,
])

<a href="{{ $href }}" class="side-link {{ $aktif ? 'is-active' : '' }}"
   @if ($aktif) aria-current="page" @endif>
    <i data-lucide="{{ $icon }}" aria-hidden="true"></i>
    <span>{{ $label }}</span>
</a>
