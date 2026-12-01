<div class="p-3">
    <div class="d-flex flex-column" id="source-list">
        @foreach ($word->sources->filter->referenceWork as $source)
            @php($work = $source->referenceWork)

            <a href="{{ $work->external_url ?? '#' }}" class="text-decoration-none text-reset">
                <div @class(['d-flex', 'gap-2', 'align-items-start', 'py-2', 'border-bottom' => ! $loop->last])>
                    <x-heroicon-s-book-open class="icon color-green flex-shrink-0"/>

                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $work->name }}</div>

                        @if ($source->notation)
                            <div class="text-muted small">{{ $source->notation }}</div>
                        @endif
                    </div>

                    @if ($work->external_url)
                        <x-heroicon-o-arrow-top-right-on-square class="icon text-muted flex-shrink-0"/>
                    @endif
                </div>
            </a>
        @endforeach
    </div>
</div>
