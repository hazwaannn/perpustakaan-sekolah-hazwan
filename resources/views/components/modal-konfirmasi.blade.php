@props([
    'id',
    'judul' => 'Konfirmasi',
    'action' => null,
    'method' => 'POST',
    'confirmLabel' => 'Konfirmasi',
    'tone' => 'primary',
    'icon' => 'alert-triangle',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-heading">
                    <span class="modal-icon" aria-hidden="true"><i data-lucide="{{ $icon }}"></i></span>
                    <h5 class="modal-title" id="{{ $id }}-label">{{ $judul }}</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST" action="{{ $action }}">
                @csrf
                @if (strtoupper($method) !== 'POST')
                    @method($method)
                @endif

                <div class="modal-body">{{ $slot }}</div>

                <div class="modal-footer">
                    <x-button variant="secondary" data-bs-dismiss="modal">Batal</x-button>
                    <x-button variant="{{ $tone }}" type="submit">{{ $confirmLabel }}</x-button>
                </div>
            </form>
        </div>
    </div>
</div>
