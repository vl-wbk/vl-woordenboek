@props([
    'name',
    'label',
    'icon',
    'active' => false,
    'count'  => null,
])

<li class="nav-item" role="presentation">
    <button @class(['nav-link', 'd-flex', 'align-items-center', 'gap-1', 'py-2', 'active' => $active])
            id="tab-{{ $name }}"
            data-bs-toggle="tab"
            data-bs-target="#pane-{{ $name }}"
            type="button"
            role="tab"
            aria-controls="pane-{{ $name }}"
            aria-selected="{{ $active ? 'true' : 'false' }}">
        <x-dynamic-component :component="$icon" class="icon"/>
        {{ $label }}

        @if ($count !== null)
            <span class="badge text-bg-secondary fw-normal">{{ $count }}</span>
        @endif
    </button>
</li>
