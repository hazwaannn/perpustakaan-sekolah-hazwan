@props(['title' => null, 'subtitle' => null, 'flush' => false])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || isset($actions))
        <header class="card-head">
            <div>
                @if ($title)<h2 class="card-title">{{ $title }}</h2>@endif
                @if ($subtitle)<p class="card-sub">{{ $subtitle }}</p>@endif
            </div>
            @isset($actions)
                <div class="card-actions">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div class="card-body {{ $flush ? 'card-body--flush' : '' }}">
        {{ $slot }}
    </div>
</section>
