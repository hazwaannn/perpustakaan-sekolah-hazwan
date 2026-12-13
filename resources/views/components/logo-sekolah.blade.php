@php
    $kandidatLogo = [
        'images/logo-sekolah.svg',
        'images/logo-sekolah.png',
        'images/logo-sekolah.jpg',
    ];

    $logo = null;
    foreach ($kandidatLogo as $path) {
        if (file_exists(public_path($path))) {
            $logo = $path;
            break;
        }
    }
@endphp

@if ($logo)
    <img class="brand-logo" src="{{ asset($logo) }}" alt="Logo {{ config('sekolah.nama') }}">
@else
    <span class="brand-mark" aria-hidden="true"></span>
@endif
