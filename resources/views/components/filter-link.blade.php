@props(['field', 'value'])

@php
    $currentFilters = request('filter', []);
    // Check if this specific filter (field=value) is currently active
    $isActive = isset($currentFilters[$field]) && $currentFilters[$field] == $value;

    // Build the next set of filters
    $nextFilters = $currentFilters;

    if ($isActive) {
        // If active, clicking the link removes the filter for this field
        unset($nextFilters[$field]);
    } else {
        // If not active, clicking the link applies the filter (field=value)
        $nextFilters[$field] = $value;
    }

    // Spatie uses the 'filter' key for all filters
    // We pass the new filters array to fullUrlWithQuery
    $query = ['filter' => $nextFilters];
    $query['page'] = null;

    $id = 'filter-'.$field.'-'.md5((string) $value);
@endphp

<div class="form-check form-switch">
    <input class="form-check-input" type="checkbox" id="{{ $id }}" value="{{ request()->fullUrlWithQuery($query) }}" onchange="location.href=this.value" @checked($isActive)>

    <label class="form-check-label" for="{{ $id }}">
        {{ $slot }}
    </label>
</div>
