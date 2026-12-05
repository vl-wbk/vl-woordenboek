@forelse($results as $article)
    {{-- Dictionary article card (white, minimal, with useful extras) --}}
    @php
        $up       = (int) ($article->upvoters_count ?? $article->upvoters()->count());
        $down     = (int) ($article->downvoters_count ?? $article->downvoters()->count());
        $votes    = $up + $down;
        $approval    = $votes > 0 ? (int) round($up / $votes * 100) : null;
        $disapproval = $approval !== null ? 100 - $approval : null;

        $isNew    = $article->created_at?->gt(now()->subDays(7)) ?? false;
        $isTop    = $votes >= 5 && $approval >= 80;

        $maxRegions     = 3;
        $visibleRegions = $article->regions->take($maxRegions);
        $hiddenRegions  = $article->regions->slice($maxRegions);
    @endphp

    @once
        <style>
            .dict-card { transition: border-color .15s, box-shadow .15s; }
            .dict-card:hover {
                border-color: var(--bs-success-border-subtle) !important;
                box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .06);
            }

            /* Letter tile */
            .dict-tile {
                width: 2.5rem; height: 2.5rem; font-size: 1.15rem;
                background: var(--bs-success-bg-subtle);
                color: var(--bs-success-text-emphasis);
            }

            /* Hover arrow */
            .dict-card .dict-arrow { opacity: 0; transform: translateX(-4px); transition: opacity .15s, transform .15s; }
            .dict-card:hover .dict-arrow,
            .dict-card:focus-within .dict-arrow { opacity: 1; transform: none; }

            /* 3-line description, no trailing margin from markdown */
            .dict-card .dict-description {
                display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;
                overflow: hidden; line-height: 1.55;
            }
            .dict-card .dict-description > :last-child { margin-bottom: 0; }

            /* Interactive bits sit above the stretched link */
            .dict-card .dict-label { position: relative; z-index: 2; }

            /* Approval meter */
            .dict-meter { width: 5rem; height: 4px; }
        </style>
    @endonce

    <article class="dict-card card border rounded-3 position-relative shadow-sm bg-white p-3">
        <div class="d-flex gap-3">

            {{-- Letter tile: gives the list a dictionary feel and a scannable anchor --}}
            <div class="dict-tile rounded-3 shadow-sm border fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0"
                aria-hidden="true">
                {{ mb_strtoupper(mb_substr($article->word, 0, 1)) }}
            </div>

            <div class="min-w-0 flex-grow-1">

                {{-- Header: Title + status chips (left) | Action buttons (right) --}}
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                        <h3 class="h5 fw-bold color-green mb-0">
                            <a href="{{ route('word-information.show', $article) }}"
                            class="stretched-link text-decoration-none text-reset">
                                {{ $article->word }}
                            </a>
                        </h3>

                        <x-heroicon-m-arrow-right class="dict-arrow icon icon-sm color-green" aria-hidden="true"/>

                        @if ($isNew)
                            <span class="badge rounded-2 bg-primary-subtle text-primary-emphasis fw-medium">
                                <x-heroicon-o-sparkles class="icon-sm me-1 "/> recent toegevoegd
                            </span>

                        @endif

                        @if ($isTop)
                            <span class="badge rounded-2l bg-success-subtle text-success-emphasis fw-medium d-inline-flex align-items-center gap-1">
                                <x-heroicon-m-star class="icon-sm me-1"/> goed beoordeeld
                            </span>
                        @endif
                    </div>

                    {{-- Quick actions (elevated above stretched-link via z-2) --}}
                    <div class="d-inline-flex align-items-center gap-1 flex-shrink-0 position-relative z-2">
                        @auth
                            @if ($article->bookmarkers->contains(auth()->user()))
                                <a href="{{ route('bookmark:remove', $article) }}" class="btn btn-sm btn-outline-danger border-0 p-1 lh-1" id="bookmark-btn-remove">
                                    <x-heroicon-o-bookmark-slash class="icon-sm me-1"/> Vergeet dit woord
                                </a>
                            @else
                                <a href="{{ route('bookmark:create', $article) }}" class="btn btn-sm btn-outline-light border-0 text-body-emphasis p-1 lh-1" id="bookmark-btn-add">
                                    <x-heroicon-o-bookmark class="icon-sm me-1"/> bewaar dit woord
                                </a>
                            @endif
                        @endauth

                        <button type="button"
                                class="btn btn-sm btn-outline-light border-0 text-body-secondary p-2 lh-1"
                                title="Delen"
                                onclick="shareWord('{{ $article->word }}', '{{ route('word-information.show', $article) }}')">
                            <x-heroicon-o-share class="icon-sm me-1"/> Delen
                        </button>
                    </div>
                </div>

                {{-- Regions (subtitle metadata underneath the header) --}}
                @if ($article->regions->isNotEmpty())
                    <div class="d-flex flex-wrap align-items-center gap-1 small text-body-tertiary mb-2 position-relative z-2">
                        <x-heroicon-o-map-pin class="icon flex-shrink-0" aria-hidden="true"/>

                        @foreach ($visibleRegions as $region)
                            <a href="{{ route('region:show', $region) }}"
                            class="text-body-secondary text-decoration-none hover-underline">
                                {{ $region->name }}</a>@if (! $loop->last)<span>,</span>@endif
                        @endforeach

                        @if ($hiddenRegions->isNotEmpty())
                            <span class="badge rounded-pill bg-body-secondary text-body-secondary fw-medium ms-1"
                                title="{{ $hiddenRegions->pluck('name')->join(', ') }}">
                                +{{ $hiddenRegions->count() }}
                            </span>
                        @endif
                    </div>
                @endif

                {{-- Description (secondary) --}}
                <div class="dict-description text-body-secondary mb-2">
                    {!! str($article->description)->words(30)->markdown()->sanitizeHtml() !!}
                </div>

                {{-- Footer: badges & stats (left) | approval meter (right) --}}
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 mt-1 border-top border-dashed small text-body-tertiary"
                    style="border-top-style: dashed !important;">

                    <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                        <div class="d-flex flex-wrap align-items-center gap-1">
                            <x:-article-status :article=$article/>
                        </div>

                        <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                        <span class="d-inline-flex align-items-center gap-1" title="Weergaven">
                            <x-heroicon-o-eye class="icon-sm flex-shrink-0" aria-hidden="true"/>
                            <span>{{ toHumanReadableNumber($article->views) }}</span>
                        </span>

                        <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                        <span class="d-inline-flex align-items-center gap-1"
                            title="Stemmen: {{ $up }} positief, {{ $down }} negatief">
                            <span class="d-inline-flex align-items-center gap-1 text-success">
                                <x-heroicon-o-hand-thumb-up class="icon-sm flex-shrink-0" aria-hidden="true"/>
                                <span>{{ toHumanReadableNumber($up) }}</span>
                            </span>

                            <span class="opacity-50" aria-hidden="true">/</span>

                            <span class="d-inline-flex align-items-center gap-1 text-danger">
                                <x-heroicon-o-hand-thumb-down class="icon-sm flex-shrink-0" aria-hidden="true"/>
                                <span>{{ toHumanReadableNumber($down) }}</span>
                            </span>
                        </span>

                        @if ($article->updated_at)
                            <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                            <time class="d-none d-sm-inline-flex align-items-center gap-1"
                                datetime="{{ $article->updated_at->toIso8601String() }}"
                                title="{{ $article->updated_at->translatedFormat('d M Y H:i') }}">
                                <x-heroicon-o-clock class="icon-sm flex-shrink-0" aria-hidden="true"/>
                                <span>{{ $article->updated_at->diffForHumans() }}</span>
                            </time>
                        @endif
                    </div>

                    @if ($approval !== null)
                        <div class="d-inline-flex align-items-center gap-2" title="{{ $approval }}% van {{ $votes }} {{ $votes === 1 ? 'stem' : 'stemmen' }} is positief">
                            <span class="fw-medium small {{ $disapproval ? 'text-success': 'text-body-secondary' }}">
                                {{ $approval }}%
                            </span>

                            <div class="dict-meter progress-stacked">
                                <div class="progress" role="progressbar" aria-label="Positieve stemmen" aria-valuenow="{{ $approval }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $approval }}%">
                                    <div class="progress-bar bg-success"></div>
                                </div>

                                <div class="progress" role="progressbar"
                                    aria-label="Negatieve stemmen"
                                    aria-valuenow="{{ $disapproval }}" aria-valuemin="0" aria-valuemax="100"
                                    style="width: {{ $disapproval }}%">
                                    <div class="progress-bar bg-danger"></div>
                                </div>
                            </div>

                            <span class="fw-medium small {{ $disapproval ? 'text-danger': 'text-body-secondary' }}">
                                {{ $disapproval }}%
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </article>

    @if (! $loop->last)
        <hr style="border-style: dashed;">
    @endif

@empty
    <div class="card bg-sidenav border-0 shadow-sm overflow-hidden">
        <div class="card-body p-4 p-md-5">
            <div class="row g-5">

                <div class="col-lg-7">
                    <div class="mb-4 text-start">
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill small fw-bold text-uppercase">Niet gevonden</span>
                        <h2 class="h2 fw-bold mb-3">"{{ request()->input('zoekterm', 'Geen zoekterm opgegeven') }}"</h2>
                        <p class="text-muted lead fs-6 mb-4">
                            @if (request()->has('filter.published_after'))
                                Er zijn sinds <strong>{{ \Carbon\Carbon::parse(request('filter.published_after'))->format('d/m/Y') }}</strong> geen nieuwe termen toegevoegd die aan je criteria voldoen.
                            @else
                                Deze term is nog niet toegevoegd aan het Vlaams Woordenboek. Als een door de gemeenschap gedreven platform zijn we afhankelijk van bijdragers/lezers zoals jij.
                            @endif
                        </p>

                        <div class="d-flex flex-wrap gap-3">
                            @if (request()->has('filter.published_after'))
                                <a class="btn btn-primary px-4 py-2 fw-bold shadow-sm" href="{{ request()->fullUrlWithQuery(['filter' => array_merge(request('filter', []), ['published_after' => null])]) }}" class="btn-remove">
                                    <x-heroicon-o-arrow-uturn-left class="icon me-2"/> Verwijder publicatie filter
                                </a>
                            @else
                                <a href="{{ route('definitions.create', ['woord' => request()->get('zoekterm')]) }}" class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                                    <x-heroicon-o-document-plus class="icon me-2"/> Dien het in als suggestie
                                </a>
                            @endif

                            @if (app(\App\Settings\VolunteerSettings::class)->pageActive)
                                <a href="{{ route('support.volunteers') }}" class="btn btn-outline-dark px-4 py-2 fw-bold shadow-sm">
                                    <x-heroicon-s-user-plus class="icon me-2"/> Zin om vrijwilliger te worden?
                                </a>
                            @endif
                        </div>
                    </div>

                    <section class="border-top pt-4 mt-5">
                        <h6 class="text-uppercase small fw-bold text-muted mb-4 tracking-wider">
                            <x-heroicon-s-light-bulb class="icon me-2"/> Hoe vind je wat je zoekt?
                        </h6>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-dark">Zoekmethode</h6>
                                        <p class="small text-muted mb-0">Zet de filter op <strong>"Bevat"</strong> voor bredere resultaten als exact niet werkt.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <i class="bi bi-archive text-primary fs-5"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-dark">Check het Archief</h6>
                                        <p class="small text-muted mb-0">Veel oudere of minder courante woorden staan in ons <strong>Archief</strong>.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-dark">Let op spelling</h6>
                                        <p class="small text-muted mb-0">Zoek op de <strong>stam</strong> van het woord of probeer een variant (bijv. 'ou' ipv 'au').</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-dark">Zoek in beschrijving</h6>
                                        <p class="small text-muted mb-0">Activeer de optie om ook in <strong>definities</strong> te zoeken naar termen.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="col-lg-5">
                    <div class="p-4 bg-white rounded-4 border border-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-shuffle me-2 text-primary"></i> Ontdek eens een Vlaams woord
                            </h6>
                            <span class="badge bg-white text-muted border fw-normal">Willekeurig</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach ($randomArticles as $article)
                                <a href="{{ route('word-information.show', $article) }}" class="btn btn-white btn-sm border bg-white shadow-sm px-3 rounded-pill hover-lift cursor-pointer">
                                    <x-heroicon-o-document-text class="icon me-1"/>{{ $article->word }}
                                </a>
                            @endforeach
                        </div>

                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 mt-2">
                            <p class="small text-dark mb-0">
                                <strong>Wist je dat?</strong> Veel Vlaamse termen verschillen per regio.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endforelse
