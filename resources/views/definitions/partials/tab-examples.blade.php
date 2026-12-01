@php
    // Editorial examples are hidden when the article was migrated with community-only examples.
    $hasEditorialExamples = ! data_get($word->migration_configuration, 'examples', false);
@endphp

<div class="p-3">
    @if ($hasEditorialExamples)
        <ul class="nav nav-pills mb-3" id="examplePills" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-1 px-2 small"
                        id="pill-redactie-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pill-redactie"
                        type="button" role="tab" aria-selected="true">
                    <x-heroicon-s-pencil-square class="icon me-1"/>
                    Redactie
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link py-1 px-2 small"
                        id="pill-community-tab"
                        data-bs-toggle="pill"
                        data-bs-target="#pill-community"
                        type="button" role="tab" aria-selected="false">
                    <x-heroicon-s-users class="icon me-1"/>
                    Community

                    @if ($exampleCount > 0)
                        <span class="badge text-bg-secondary fw-normal ms-1">{{ $exampleCount }}</span>
                    @endif
                </button>
            </li>
        </ul>

        <div class="tab-content" id="examplePillContent">
            <div class="tab-pane fade show active"
                 id="pill-redactie"
                 role="tabpanel"
                 aria-labelledby="pill-redactie-tab">
                <div class="py-1 markdown-text">
                    {!! str($word->example)->markdown()->sanitizeHtml() !!}
                </div>
            </div>

            <div class="tab-pane fade"
                 id="pill-community"
                 role="tabpanel"
                 aria-labelledby="pill-community-tab">
                <livewire:user-examples-list :articleId="$word->id"/>
                <hr class="my-3"/>
                <livewire:submit-user-example cssClasses="mt-2" :articleId="$word->id"/>
            </div>
        </div>
    @else
        <livewire:user-examples-list :articleId="$word->id"/>
        <hr class="my-3"/>
        <div class="bg-light p-2">
            <livewire:submit-user-example :articleId="$word->id"/>
        </div>
    @endif
</div>
