@if (flash()->message)
    <div id="flash-alert" class="alert {{ flash()->class }} border-0 rounded-0 small mb-0 py-2" role="alert">
        {{ flash()->message }}
    </div>
@endif

@if (session()->has('status'))
    <div class="alert alert-success border-0 rounded-0 small mb-0 py-2" role="alert">
        <strong>Succes:</strong>
        {{ session('status') }}
    </div>
@endif

<div class="p-3" id="description-content">
    <div class="row g-3 align-items-start">
        @if ($word->image_url)
            <div class="col-sm-auto">
                <figure class="mb-0">
                    <a href="{{ $word->image_url }}" target="_blank" rel="noopener">
                        <img id="word-image"
                             src="{{ $word->image_url }}"
                             alt="{{ $word->image_alt ?? $word->word }}"
                             class="rounded border object-fit-cover"
                             style="width:150px;height:150px;"
                             loading="lazy"/>
                    </a>

                    @if ($word->image_alt)
                        <figcaption class="small text-muted mt-1">{{ $word->image_alt }}</figcaption>
                    @endif
                </figure>
            </div>
        @endif

        <div id="description-text" class="{{ $word->image_url ? 'col' : 'col-12' }}">
            @auth
                @unless ($word->syllables)
                    <section class="suggest-syllables">
                        <livewire:suggest-syllables :article="$word"/>
                    </section>
                @endunless
            @endauth

            <div class="markdown-text fs-6 lh-lg">
                {!! str($word->description)->markdown()->sanitizeHtml() !!}
            </div>
        </div>
    </div>

    {{-- Footer: contributor + audit links --}}
    <div class="border-top mt-3 pt-2">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">

            <ul class="list-inline mb-0 text-muted small">
                <li class="list-inline-item">
                    <strong>Inzender:</strong>

                    @if ($word->hasLinkableAuthor())
                        <a href="{{ route('account:public', $word->author) }}" class="fw-bold color-green">
                            {{ $word->contributor_display_name }}
                        </a>
                    @else
                        <span class="fw-bold">{{ $word->contributor_display_name }}</span>
                    @endif
                </li>

                @if ($word->isPublished())
                    <li class="list-inline-item">|</li>
                    <li class="list-inline-item">
                        <strong>Publicatiedatum:</strong>
                        {{ $word->published_at->translatedFormat('d F Y') }}
                    </li>
                @endif
            </ul>

            @if ($word->audits->isNotEmpty())
                <div id="audit-links" class="d-flex gap-2">
                    <a id="revision-history-link"
                       href="{{ route('article:revisions', $word) }}"
                       class="small text-muted text-decoration-none d-flex align-items-center gap-1">
                        <x-heroicon-o-clock class="icon"/>
                        Bewerkingsgeschiedenis

                        @if (($revisionCount ?? 0) > 0)
                            <span class="badge bg-secondary-subtle text-secondary-emphasis fw-normal">
                                {{ $revisionCount }}
                            </span>
                        @endif
                    </a>

                    <span class="text-muted">·</span>

                    <a id="contributors-link"
                       href="{{ route('article:revisions', $word) }}?event=updated"
                       class="small text-muted text-decoration-none d-flex align-items-center gap-1">
                        <x-heroicon-o-users class="icon"/>
                        Bijdragers
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
