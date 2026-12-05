@php
    $nextDirection = ! $isActive
        ? ($descFirst ? 'desc' : 'asc')
        : ($direction === 'asc' ? 'desc' : 'asc');

    $title = 'Sorteren op ' . ($nextDirection === 'desc' ? 'aflopend' : 'oplopend');
@endphp

<a href="{{ $href }}" title="{{ $title }}" {{ $attributes->class(['d-flex align-items-center justify-content-between py-1 text-decoration-none text-body link-primary']) }}>
    <span class="d-inline-flex align-items-center gap-2 @class(['fw-medium' => $isActive])">
        @if ($isActive)
            @if ($direction === 'desc')
                <x-heroicon-o-arrow-down class="icon text-muted" aria-hidden="true" />
            @else
                <x-heroicon-o-arrow-up class="icon text-muted" aria-hidden="true" />
            @endif
        @else
            <x-heroicon-o-arrows-up-down class="icon text-muted opacity-50" aria-hidden="true" />
        @endif

        <span>{{ $slot }}</span>
    </span>

    @if ($isActive && $direction !== null)
        <span class="text-muted small">{{ $direction }}</span>
    @endif
</a>
