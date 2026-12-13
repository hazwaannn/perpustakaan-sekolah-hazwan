@props([
    'for',
    'label',
    'help' => null,
    'required' => false,
])

@php($adaError = $errors->has($for))

<div class="field {{ $adaError ? 'has-error' : '' }} {{ $attributes->get('class') }}">
    <label for="{{ $for }}">
        {{ $label }}
        @if ($required)<span class="wajib" aria-hidden="true">*</span>@endif
    </label>

    {{ $slot }}

    @if ($help && ! $adaError)
        <p class="field-help" id="{{ $for }}-help">{{ $help }}</p>
    @endif

    @error($for)
        <p class="field-error" id="{{ $for }}-error">{{ $message }}</p>
    @enderror
</div>
