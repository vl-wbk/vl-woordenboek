@props([
    'name',
    'active' => false,
])

<div @class(['tab-pane', 'fade', 'show active' => $active])
     id="pane-{{ $name }}"
     role="tabpanel"
     aria-labelledby="tab-{{ $name }}">
    {{ $slot }}
</div>
