@php
    $notifikasi = [];

    if (session('sukses')) {
        $notifikasi[] = ['tone' => 'sukses', 'icon' => 'circle-check', 'pesan' => session('sukses')];
    }

    if (session('galat')) {
        $notifikasi[] = ['tone' => 'bahaya', 'icon' => 'circle-alert', 'pesan' => session('galat')];
    }

    if ($errors->any()) {
        $notifikasi[] = ['tone' => 'bahaya', 'icon' => 'circle-alert', 'pesan' => 'Periksa kembali isian yang bertanda.'];
    }
@endphp

@if ($notifikasi)
    <div class="toast-stack" aria-live="polite" aria-atomic="true">
        @foreach ($notifikasi as $item)
            <div class="toast-item toast-item--{{ $item['tone'] }}" data-toast
                 role="{{ $item['tone'] === 'sukses' ? 'status' : 'alert' }}">
                <i data-lucide="{{ $item['icon'] }}" aria-hidden="true"></i>
                <p>{{ $item['pesan'] }}</p>
                <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">
                    <i data-lucide="x" aria-hidden="true"></i>
                </button>
            </div>
        @endforeach
    </div>
@endif
