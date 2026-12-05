@extends('layouts.application-blank', ['title' => 'Label informatie'])

{{--
    Optional variables (each block only shows when the controller provides it,
    see label-controller-additions.md):

      $letters         Collection<string, int>  letter => number of words, for the A–Z grid
      $perPageOptions  list<int>                e.g. [12, 24, 48], for the per-page control
      $relatedLabels   Collection<Label>        labels that share words with this one
--}}

@section('jumbotron')
    @php
        $stats = [
            ['icon' => 'heroicon-o-link',                      'label' => 'Woorden',   'value' => $analytics['word']['statistic']],
            ['icon' => 'heroicon-o-eye',                       'label' => 'Weergaves', 'value' => $analytics['views']['statistic']],
            ['icon' => 'heroicon-o-user-group',                'label' => 'Auteurs',   'value' => $analytics['contributor']['statistic']],
            ['icon' => 'heroicon-o-chat-bubble-left-ellipsis', 'label' => 'Meldingen', 'value' => $analytics['report']['statistic']],
        ];
    @endphp

    <header class="border-bottom"
            style="background: linear-gradient(180deg, rgba(var(--bs-success-rgb), .07) 0%, rgba(var(--bs-body-bg-rgb), 1) 100%);">
        <div class="container-fluid py-4 py-lg-5">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">

                    {{-- Breadcrumb --}}
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb small mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ url('/') }}" class="link-secondary text-decoration-none d-inline-flex align-items-center">
                                    <x-heroicon-o-home class="icon-sm me-1"/>Home
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('label:index') }}" class="link-secondary text-decoration-none">Labels</a>
                            </li>
                            <li class="breadcrumb-item active text-body-secondary" aria-current="page">{{ $label->name }}</li>
                        </ol>
                    </nav>

                    <div class="row align-items-center g-4 g-lg-5">

                        {{-- Linkerkolom: Label-identiteit en acties --}}
                       <div class="col-lg-7">
    <div class="d-flex align-items-start gap-3 gap-sm-4">
        <div class="rounded-2 bg-success-subtle text-success-emphasis d-none d-sm-inline-flex align-items-center justify-content-center flex-shrink-0 border border-success-subtle"
             style="width: 3.5rem; height: 3.5rem;" aria-hidden="true">
            <x-heroicon-o-tag style="width: 1.5rem; height: 1.5rem;"/>
        </div>

        <div class="min-w-0">
            <h1 class="display-5 fw-bold text-body-emphasis special-elite-regular text-break mb-2 lh-1.1">
                {{ $label->name }}
            </h1>

            @if ($label->description)
                <p class="fs-6 text-body-secondary mb-0 lh-base" style="max-width: 38rem;">
                    {{ $label->description }}
                </p>
            @else
                <p class="small text-body-tertiary fst-italic mb-0">
                    Geen aanvullende beschrijving beschikbaar.
                </p>
            @endif

            {{-- Subtiel brutalistische knoppenbalk met zachte rondingen en inktaccent --}}
            {{-- Subtiel brutalistische knoppenbalk met vloeiende hoek-inktvlekken --}}
<div class="d-flex flex-wrap align-items-center gap-2 mt-4">
    {{-- Primair: vlek vloeit vanuit rechtsboven naar binnen --}}
    <a href="{{ route('definitions.create') }}"
       class="btn btn-success btn-sm rounded-2 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
       style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .25);">
        <svg class="position-absolute top-0 end-0 pe-none"
             width="54"
             height="38"
             viewBox="0 0 54 38"
             fill="none"
             preserveAspectRatio="none"
             aria-hidden="true">
            <path d="M16 0H54V33C46 36 41 28 31 28C21 28 11 30 9 22C7 14 16 8 16 0Z"
                  fill="currentColor"
                  class="text-dark"
                  fill-opacity="0.18"/>
        </svg>
        <x-heroicon-m-plus class="position-relative me-1" style="width: .95rem; height: .95rem;"/>
        <span class="position-relative">Woord toevoegen</span>
    </a>

    {{-- Secundair: vlek vloeit vanuit linksonder naar binnen --}}
    @if ($relatedArticles->isNotEmpty())
        <a href="{{ route('word-information.show', $relatedArticles->random()) }}"
           class="btn btn-body btn-sm rounded-2 border border-dark-subtle px-3 py-2 fw-medium text-body-emphasis d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
           style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
            <svg class="position-absolute bottom-0 start-0 pe-none"
                 width="58"
                 height="36"
                 viewBox="0 0 58 36"
                 fill="none"
                 preserveAspectRatio="none"
                 aria-hidden="true">
                <path d="M0 7C9 4 14 13 24 13C34 13 44 11 46 19C48 26 40 31 39 36H0V7Z"
                      fill="currentColor"
                      class="text-dark"
                      fill-opacity="0.07"/>
            </svg>
            <x-heroicon-o-light-bulb class="position-relative me-1 text-body-secondary" style="width: .9rem; height: .9rem;"/>
            <span class="position-relative me-1">Verras me</span>
        </a>
    @endif

    {{-- Tertiair: subtiele golvende vlek rechtsboven --}}
    <button type="button"
            class="btn btn-link btn-sm rounded-2 link-secondary text-decoration-none px-2.5 py-2 fw-normal d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
            onclick="shareLink(this, @js($label->name), @js(url()->current()))">
        <svg class="position-absolute top-0 end-0 pe-none"
             width="44"
             height="32"
             viewBox="0 0 44 32"
             fill="none"
             preserveAspectRatio="none"
             aria-hidden="true">
            <path d="M12 0H44V27C37 29 33 22 25 22C17 22 9 24 7 17C5 11 12 6 12 0Z"
                  fill="currentColor"
                  class="text-dark"
                  fill-opacity="0.06"/>
        </svg>
        <x-heroicon-o-share class="position-relative" style="width: .9rem; height: .9rem;"/>
        <span class="position-relative" data-label>Delen</span>
    </button>
</div>
        </div>
    </div>
</div>

                        {{-- Rechterkolom: Statistieken & meest gezocht woord --}}
                        <div class="col-lg-5">

    <div class="card rounded-0 border border-dark-subtle bg-body position-relative overflow-hidden"
         style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .18);">

        {{-- Subtiele inktvlek rechtsboven --}}
        <svg class="position-absolute top-0 end-0 pe-none"
             width="130"
             height="130"
             viewBox="0 0 130 130"
             fill="none"
             aria-hidden="true"
             style="transform: translate(24%, -24%);">
            <path d="M76 16C92 14 109 23 114 38C119 52 110 66 113 80C116 94 108 111 93 114C78 117 65 104 51 103C37 102 21 109 15 96C9 83 22 68 25 53C28 38 22 21 36 16C50 11 60 18 76 16Z"
                  fill="currentColor"
                  class="text-dark"
                  fill-opacity="0.07"/>
            <circle cx="26" cy="28" r="3.5" fill="currentColor" class="text-dark" fill-opacity="0.09"/>
            <circle cx="106" cy="96" r="2.5" fill="currentColor" class="text-dark" fill-opacity="0.08"/>
        </svg>

        <div class="row row-cols-2 g-0 border-bottom border-dark-subtle position-relative">
            @foreach ($stats as $index => $stat)
                @php
                    $isLeftCol = $index % 2 === 0;
                    $isTopRow  = $index < 2;
                @endphp
                <div class="col p-3 p-sm-4 position-relative {{ $isLeftCol ? 'border-end border-dark-subtle' : '' }} {{ $isTopRow ? 'border-bottom border-dark-subtle' : '' }}">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                        <span class="text-uppercase fw-semibold text-body-secondary text-truncate"
                              style="font-size: .68rem; letter-spacing: .1em;">
                            {{ $stat['label'] }}
                        </span>
                        <x-dynamic-component :component="$stat['icon']"
                                             class="text-body-tertiary flex-shrink-0"
                                             style="width: .9rem; height: .9rem;"/>
                    </div>
                    <div class="h4 fw-bold text-body-emphasis mb-0 lh-1 font-monospace">
                        {{ $stat['value'] }}
                    </div>
                </div>
            @endforeach
        </div>

        @if ($popularWord)
            <a href="{{ route('word-information.show', $popularWord) }}"
               class="position-relative d-flex align-items-center justify-content-between gap-3 px-3 px-sm-4 py-3 text-decoration-none text-body-emphasis bg-body overflow-hidden"
               onmouseover="this.classList.replace('bg-body', 'bg-body-tertiary')"
               onmouseout="this.classList.replace('bg-body-tertiary', 'bg-body')">

                {{-- Subtiele inktvlek linksonder in de meest-gezocht-strook --}}
                <svg class="position-absolute bottom-0 start-0 pe-none"
                     width="96"
                     height="56"
                     viewBox="0 0 96 56"
                     fill="none"
                     aria-hidden="true"
                     style="transform: translate(-18%, 25%);">
                    <path d="M12 22C20 11 36 12 46 21C56 30 62 42 52 50C42 58 22 55 11 47C2 40 4 33 12 22Z"
                          fill="currentColor"
                          class="text-dark"
                          fill-opacity="0.06"/>
                    <circle cx="66" cy="24" r="2.2" fill="currentColor" class="text-dark" fill-opacity="0.08"/>
                </svg>

                <div class="position-relative min-w-0">
                    <div class="text-uppercase fw-semibold text-body-secondary lh-1 mb-1"
                         style="font-size: .66rem; letter-spacing: .12em;">
                        Meest gezocht
                    </div>
                    <div class="fw-bold fs-6 text-truncate lh-sm">
                        {{ $popularWord->word }}
                    </div>
                </div>

                <span class="position-relative font-monospace small text-body-secondary flex-shrink-0"
                      aria-hidden="true">-&gt;</span>
            </a>
        @endif
    </div>
</div>

                    </div>
                </div>
            </div>
        </div>
    </header>
@endsection

@section('content')
    {{-- Restore the saved view (list/cards) when the URL doesn't name one. Runs early to limit flicker. --}}
    <script>
        (function () {
            var params = new URLSearchParams(location.search);
            if (params.has('weergave')) return;
            try {
                if (localStorage.getItem('labelView') === 'kaarten') {
                    params.set('weergave', 'kaarten');
                    location.replace(location.pathname + '?' + params.toString() + location.hash);
                }
            } catch (e) {}
        })();
    </script>

    @php
        $letters        = $letters ?? null;
        $perPageOptions = $perPageOptions ?? null;
        $relatedLabels  = $relatedLabels ?? collect();

        $sortOptions = [
            'alfabetisch'  => 'Alfabetisch (A–Z)',
            'populariteit' => 'Meest bekeken',
            'recent'       => 'Recent toegevoegd',
        ];

        $view         = request('weergave') === 'kaarten' ? 'kaarten' : 'lijst';
        $searchTerm   = trim((string) request('zoekterm'));
        $activeSort   = request('sortering');
        $activeLetter = strtoupper((string) request('letter'));
        $hasFilter    = $searchTerm !== '' || filled($activeSort) || $activeLetter !== '';
        $resetUrl     = url()->current().'?weergave='.$view.'#woorden';

        // Paginator links keep every active parameter (also used by the keyboard shortcuts)
        $relatedArticles->appends(request()->query());

        // Plain-text excerpt: strip the markdown/HTML first, then cut on words
        $excerptFor = fn ($article) => str(strip_tags((string) str($article->description)->markdown()->sanitizeHtml()))
            ->squish()
            ->words(25);

        // Active filters as removable chips
        $chips = collect();
        if ($searchTerm !== '') {
            $chips->push(['label' => '“'.$searchTerm.'”', 'remove' => ['zoekterm' => null]]);
        }
        if (filled($activeSort) && isset($sortOptions[$activeSort])) {
            $chips->push(['label' => $sortOptions[$activeSort], 'remove' => ['sortering' => null]]);
        }
        if ($activeLetter !== '') {
            $chips->push(['label' => 'Begint met '.$activeLetter, 'remove' => ['letter' => null]]);
        }
    @endphp

    @once
        <style>
            #woorden { scroll-margin-top: 1rem; }

            .label-side .side-title { font-size: .7rem; letter-spacing: .06em; }

            .label-tile {
                background: var(--bs-success-bg-subtle);
                color: var(--bs-success-text-emphasis);
                font-weight: 700;
            }

            /* A–Z grid */
            .letter-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: .25rem; }
            .letter-grid .btn { padding: .2rem 0; font-size: .75rem; font-weight: 600; }
            .letter-grid .btn.disabled { opacity: .3; pointer-events: none; }

            /* List rows */
            .label-row { transition: background-color .15s; }
            .label-row:hover { background-color: var(--bs-light); }
            .label-row .label-arrow { opacity: 0; transform: translateX(-4px); transition: opacity .15s, transform .15s; }
            .label-row:hover .label-arrow,
            .label-row:focus-within .label-arrow { opacity: 1; transform: none; }

            /* Quiet quick actions: visible on hover/focus (always on touch), above the stretched link */
            .label-action { position: relative; z-index: 2; opacity: 0; transition: opacity .15s, color .15s; }
            .label-row:hover .label-action,
            .label-card:hover .label-action,
            .label-action:focus-visible { opacity: 1; }
            @media (hover: none) { .label-action { opacity: 1; } }

            /* Cards */
            .label-card { transition: border-color .15s, box-shadow .15s, transform .15s; }
            .label-card:hover {
                border-color: var(--bs-success-border-subtle) !important;
                box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .06);
                transform: translateY(-2px);
            }

            .label-excerpt {
                display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;
                -webkit-line-clamp: 2;
            }
            .label-card .label-excerpt { -webkit-line-clamp: 3; }
        </style>
    @endonce

    <div class="py-4 py-lg-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">

                    {{-- Mobile: filters sit behind a button so the words stay the focus --}}
                    <button type="button"
                            class="btn btn-white border bg-white shadow-sm w-100 d-lg-none d-flex align-items-center justify-content-between mb-3"
                            onclick="document.getElementById('label-filters').classList.toggle('d-none')">
                        <span class="d-inline-flex align-items-center gap-2 fw-semibold">
                            <x-heroicon-o-adjustments-horizontal class="icon"/> Zoeken &amp; filters
                            @if ($chips->isNotEmpty())
                                <span class="badge rounded-pill bg-success">{{ $chips->count() }}</span>
                            @endif
                        </span>
                        <x-heroicon-m-chevron-down class="icon-sm"/>
                    </button>

                    <div class="row g-4">

                        {{-- ═════════ Sidebar: refine ═════════ --}}
                        <aside class="col-12 col-lg-3 label-side">
                            <button type="submit" class="btn btn-dark rounded-3 border border-dark w-100 fw-semibold d-inline-flex align-items-center justify-content-center position-relative overflow-hidden" aria-label="Zoeken">
                                                        <x-heroicon-o-magnifying-glass class="icon me-2"/> hffhfhfh
                                                    </button>
                            <hr style="border-style: dashed;">
                            <div id="label-filters" class="d-none d-lg-block">
                                <div class="sticky-top d-flex flex-column gap-3 p-1 m-n1"
                                     style="top: 1rem; max-height: calc(100vh - 2rem); overflow-y: auto; scrollbar-width: thin;">

                                    {{-- Card 1: search, sort, letter, per page --}}
                                    <div class="card shadow-sm rounded-3 bg-white">
                                        <div class="card-body p-3">

                                            <form action="{{ url()->current() }}#woorden" method="GET" role="search">
                                                <input type="hidden" name="weergave" value="{{ $view }}">
                                                @if ($activeLetter !== '')
                                                    <input type="hidden" name="letter" value="{{ $activeLetter }}">
                                                @endif
                                                @if (filled(request('per_pagina')))
                                                    <input type="hidden" name="per_pagina" value="{{ request('per_pagina') }}">
                                                @endif

                                                {{-- Search --}}
                                                <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                                    <x-heroicon-o-magnifying-glass class="icon-sm"/> Zoeken in dit label
                                                </span>

                                                <div class="input-group input-group-sm mb-3">
                                                    <label for="label-search" class="visually-hidden">Doorzoek dit label</label>
                                                    <input id="label-search" type="search" name="zoekterm"
                                                           value="{{ $searchTerm }}"
                                                           class="form-control bg-white"
                                                           placeholder="Typ een woord…"
                                                           autocomplete="off">
                                                    <span class="input-group-text bg-white d-none d-xl-inline-flex" title="Druk op / om te zoeken">
                                                        <kbd class="bg-body-secondary text-body-secondary fw-normal">/</kbd>
                                                    </span>
                                                    <button type="submit" class="btn btn-dark px-3" aria-label="Zoeken">
                                                        <x-heroicon-o-magnifying-glass class="icon-sm"/>
                                                    </button>
                                                </div>

                                                <hr class="my-3 opacity-50" style="border-style: dashed;">

                                                {{-- Sort --}}
                                                <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                                    <x-heroicon-o-bars-arrow-down class="icon-sm"/> Sorteren op
                                                </span>

                                                <div class="d-flex flex-column gap-1">
                                                    @foreach ($sortOptions as $value => $text)
                                                        <input type="radio" class="btn-check" name="sortering"
                                                               id="sort-{{ $value }}" value="{{ $value }}" autocomplete="off"
                                                               @checked($activeSort === $value)
                                                               onchange="this.form.submit()">
                                                        <label for="sort-{{ $value }}"
                                                               class="btn btn-sm text-start d-flex align-items-center justify-content-between {{ $activeSort === $value ? 'btn-outline-success fw-semibold' : 'border-0 text-body-secondary' }}">
                                                            {{ $text }}
                                                            @if ($activeSort === $value)
                                                                <x-heroicon-m-check class="icon-sm"/>
                                                            @endif
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </form>

                                            {{-- A–Z grid (only when the controller provides the letters) --}}
                                            @if ($letters)
                                                <hr class="my-3 opacity-50" style="border-style: dashed;">

                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1">
                                                        <x-heroicon-o-language class="icon-sm"/> Beginletter
                                                    </span>
                                                    @if ($activeLetter !== '')
                                                        <a href="{{ request()->fullUrlWithQuery(['letter' => null, 'page' => null]) }}#woorden"
                                                           class="small text-decoration-none text-muted">Alle</a>
                                                    @endif
                                                </div>

                                                <div class="letter-grid" aria-label="Filter op beginletter">
                                                    @foreach (range('A', 'Z') as $letter)
                                                        @php $count = (int) ($letters[$letter] ?? 0); @endphp
                                                        <a href="{{ request()->fullUrlWithQuery(['letter' => $activeLetter === $letter ? null : $letter, 'page' => null]) }}#woorden"
                                                           class="btn btn-sm {{ $activeLetter === $letter ? 'btn-success' : 'btn-outline-secondary bg-white' }} {{ $count === 0 ? 'disabled' : '' }}"
                                                           title="{{ $count }} {{ $count === 1 ? 'woord' : 'woorden' }}"
                                                           @if ($count === 0) tabindex="-1" aria-disabled="true" @endif>
                                                            {{ $letter }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif

                                            {{-- Per page --}}
                                            @if ($perPageOptions && $relatedArticles->total() > min($perPageOptions))
                                                <hr class="my-3 opacity-50" style="border-style: dashed;">

                                                <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                                    <x-heroicon-o-queue-list class="icon-sm"/> Per pagina
                                                </span>

                                                <div class="btn-group btn-group-sm w-100" role="group" aria-label="Aantal per pagina">
                                                    @foreach ($perPageOptions as $option)
                                                        <a href="{{ request()->fullUrlWithQuery(['per_pagina' => $option, 'page' => null]) }}#woorden"
                                                           class="btn {{ $relatedArticles->perPage() === (int) $option ? 'btn-secondary' : 'btn-outline-secondary' }}"
                                                           aria-pressed="{{ $relatedArticles->perPage() === (int) $option ? 'true' : 'false' }}">
                                                            {{ $option }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif

                                            @if ($hasFilter)
                                                <hr class="my-3 opacity-50" style="border-style: dashed;">
                                                <a href="{{ $resetUrl }}"
                                                   class="small text-decoration-none text-body-secondary d-inline-flex align-items-center gap-1">
                                                    <x-heroicon-o-x-mark class="icon-sm"/> Filters wissen
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Card 2: related labels (only when provided) --}}
                                    @if ($relatedLabels->isNotEmpty())
                                        <div class="card border-0 shadow-sm rounded-2 bg-white">
                                            <div class="card-body p-3">
                                                <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                                    <x-heroicon-o-squares-plus class="icon-sm"/> Gerelateerde labels
                                                </span>

                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($relatedLabels as $related)
                                                        <a href="{{ route('label:show', $related) }}"
                                                           class="badge rounded-pill bg-success-subtle text-success-emphasis fw-medium text-decoration-none d-inline-flex align-items-center gap-1 py-2 px-2">
                                                            {{ $related->name }}
                                                            @isset($related->articles_count)
                                                                <span class="opacity-75">{{ $related->articles_count }}</span>
                                                            @endisset
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Card 3: call to action --}}
                                    <div class="card border-0 rounded-3 bg-success-subtle">
                                        <div class="card-body p-3">
                                            <h6 class="fw-bold text-dark mb-1">Ontbreekt er een woord?</h6>
                                            <p class="small text-body-secondary mb-3">Help het woordenboek groeien met je eigen bijdrage.</p>
                                            <a href="{{ route('definitions.create') }}" class="btn btn-success btn-sm fw-medium w-100">
                                                <x-heroicon-o-plus class="icon-sm me-1"/> Woord toevoegen
                                            </a>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </aside>

                        {{-- ═════════ Results ═════════ --}}
                        <main class="col-12 col-lg-9">
                            <section id="woorden">

                                {{-- Heading + count + view toggle --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <h2 class="h4 fw-bold text-body-emphasis mb-0">Woorden</h2>
                                    <span class="badge rounded-pill bg-success-subtle text-success-emphasis fw-medium">
                                        {{ toHumanReadableNumber($relatedArticles->total()) }}
                                    </span>

                                    {{-- View toggle: list or cards (the choice is remembered in this browser) --}}
                                    <div class="ms-auto d-inline-flex align-items-center gap-1 p-1 rounded-2 border border-dark-subtle bg-body"
     role="group"
     aria-label="Weergave"
     style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">

    {{-- Lijstweergave --}}
    <a href="{{ request()->fullUrlWithQuery(['weergave' => 'lijst', 'page' => null]) }}#woorden"
       data-view-toggle="lijst"
       aria-label="Lijstweergave"
       aria-pressed="{{ $view === 'lijst' ? 'true' : 'false' }}"
       class="btn btn-sm rounded-2 px-2.5 py-1.5 d-inline-flex align-items-center justify-content-center position-relative overflow-hidden {{ $view === 'lijst' ? 'btn-success border border-dark text-white' : 'btn-link link-secondary text-decoration-none border border-transparent' }}">

        @if ($view === 'lijst')
            <svg class="position-absolute top-0 end-0 pe-none"
                 width="24"
                 height="20"
                 viewBox="0 0 24 20"
                 fill="none"
                 preserveAspectRatio="none"
                 aria-hidden="true">
                <path d="M8 0H24V16C20 18 17 13 12 13C7 13 4 14 3 10C2 6 8 4 8 0Z"
                      fill="currentColor"
                      class="text-dark"
                      fill-opacity="0.14"/>
            </svg>
        @endif

        <x-heroicon-m-list-bullet class="position-relative" style="width: 1rem; height: 1rem;"/>
    </a>

    {{-- Kaartweergave --}}
    <a href="{{ request()->fullUrlWithQuery(['weergave' => 'kaarten', 'page' => null]) }}#woorden"
       data-view-toggle="kaarten"
       aria-label="Kaartweergave"
       aria-pressed="{{ $view === 'kaarten' ? 'true' : 'false' }}"
       class="btn btn-sm rounded-2 px-2.5 py-1.5 d-inline-flex align-items-center justify-content-center position-relative overflow-hidden {{ $view === 'kaarten' ? 'btn-success border border-dark text-white' : 'btn-link link-secondary text-decoration-none border border-transparent' }}">

        @if ($view === 'kaarten')
            <svg class="position-absolute top-0 end-0 pe-none"
                 width="24"
                 height="20"
                 viewBox="0 0 24 20"
                 fill="none"
                 preserveAspectRatio="none"
                 aria-hidden="true">
                <path d="M8 0H24V16C20 18 17 13 12 13C7 13 4 14 3 10C2 6 8 4 8 0Z"
                      fill="currentColor"
                      class="text-dark"
                      fill-opacity="0.14"/>
            </svg>
        @endif

        <x-heroicon-m-squares-2x2 class="position-relative" style="width: 1rem; height: 1rem;"/>
    </a>
</div>
                                </div>

                                {{-- Active filters: visible state + one-click removal --}}
                                @if ($chips->isNotEmpty())
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                        @foreach ($chips as $chip)
                                            <a href="{{ request()->fullUrlWithQuery($chip['remove'] + ['page' => null]) }}#woorden"
                                               class="badge rounded-pill bg-success-subtle text-success-emphasis fw-medium text-decoration-none d-inline-flex align-items-center gap-1 py-2 px-2"
                                               title="Filter verwijderen">
                                                {{ $chip['label'] }}
                                                <x-heroicon-m-x-mark class="icon-xs"/>
                                            </a>
                                        @endforeach

                                        <a href="{{ $resetUrl }}" class="small text-decoration-none text-body-secondary">Alles wissen</a>
                                    </div>


                                @endif

                                <hr style="border-style: dashed;">

                                @if ($relatedArticles->isNotEmpty())

                                    @if ($view === 'lijst')
                                        {{-- ───── List view ───── --}}


                                                {{-- ───── List view ───── --}}
@once
    <style>
        .dict-card {
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        }
        .dict-card:hover {
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .20) !important;
            border-color: var(--bs-dark) !important;
        }

        /* Hover arrow */
        .dict-card .dict-arrow {
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity .15s ease, transform .15s ease;
        }
        .dict-card:hover .dict-arrow,
        .dict-card:focus-within .dict-arrow {
            opacity: 1;
            transform: none;
        }

        /* 3-line description, no trailing margin from markdown */
        .dict-card .dict-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.55;
        }
        .dict-card .dict-description > :last-child {
            margin-bottom: 0;
        }

        /* Approval meter */
        .dict-meter {
            width: 4.5rem;
            height: 4px;
            border-radius: 999px;
            overflow: hidden;
        }

    </style>
@endonce

<div class="d-flex flex-column gap-3">
    @foreach ($relatedArticles as $article)
        @php
            $up          = (int) ($article->upvoters_count ?? $article->upvoters()->count());
            $down        = (int) ($article->downvoters_count ?? $article->downvoters()->count());
            $votes       = $up + $down;
            $approval    = $votes > 0 ? (int) round($up / $votes * 100) : null;
            $disapproval = $approval !== null ? 100 - $approval : null;

            $isNew = $article->created_at?->gt(now()->subDays(7)) ?? false;
            $isTop = $votes >= 5 && $approval >= 80;

            $maxRegions     = 3;
            $visibleRegions = $article->regions->take($maxRegions);
            $hiddenRegions  = $article->regions->slice($maxRegions);
        @endphp

        <article class="dict-card card rounded-2 border border-dark-subtle bg-body position-relative overflow-hidden p-2 p-sm-3"
                 style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">

            {{-- Subtiele hoek-inktvlek rechtsboven --}}
            <svg class="position-absolute top-0 end-0 pe-none"
                 width="124"
                 height="82"
                 viewBox="0 0 124 82"
                 fill="none"
                 preserveAspectRatio="none"
                 aria-hidden="true">
                <path d="M34 0H124V70C108 75 95 59 74 59C53 59 32 63 27 46C22 29 34 15 34 0Z"
                      fill="currentColor"
                      class="text-dark"
                      fill-opacity="0.06"/>
            </svg>

            <div class="d-flex gap-3 position-relative">

                {{-- Letter tile --}}
                <div class="rounded-2 border border-dark-subtle bg-body-tertiary text-body-emphasis fw-bold font-monospace d-none d-sm-inline-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 2.75rem; height: 2.75rem; font-size: 1.1rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);"
                     aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($article->word, 0, 1)) }}
                </div>

                <div class="min-w-0 flex-grow-1">

                    {{-- Header: Title + status chips (left) | Action buttons (right) --}}
                    <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2 min-w-0">
                            <h3 class="h5 fw-bold color-green mb-0">
                                <a href="{{ route('word-information.show', $article) }}"
                                   class="stretched-link text-decoration-none text-reset">
                                    {{ $article->word }}
                                </a>
                            </h3>

                            <x-heroicon-m-arrow-right class="dict-arrow color-green flex-shrink-0"
                                                      style="width: .95rem; height: .95rem;"
                                                      aria-hidden="true"/>

                            @if ($isNew)
                                <span class="badge rounded-2 bg-primary-subtle text-primary-emphasis border border-primary-subtle fw-semibold d-inline-flex align-items-center gap-1"
                                      style="font-size: .7rem;">
                                    <x-heroicon-o-light-bulb style="width: .8rem; height: .8rem;"/>
                                    <span>recent toegevoegd</span>
                                </span>
                            @endif

                            @if ($isTop)
                                <span class="badge rounded-2 bg-success-subtle text-success-emphasis border border-success-subtle fw-semibold d-inline-flex align-items-center gap-1"
                                      style="font-size: .7rem;">
                                    <x-heroicon-m-star style="width: .8rem; height: .8rem;"/>
                                    <span>goed beoordeeld</span>
                                </span>
                            @endif
                        </div>

                        {{-- Quick actions (elevated above stretched-link via z-2) --}}
                        <div class="d-inline-flex align-items-center gap-2 flex-shrink-0 position-relative z-2">
                            @auth
                                @if ($article->bookmarkers->contains(auth()->user()))
                                    <a href="{{ route('bookmark:remove', $article) }}"
                                       id="bookmark-btn-remove"
                                       class="btn btn-sm rounded-2 border border-danger-subtle bg-danger-subtle text-danger-emphasis px-2.5 py-1 fw-medium d-inline-flex align-items-center gap-1">
                                        <x-heroicon-o-bookmark-slash style="width: .85rem; height: .85rem;"/>
                                        <span>Vergeet dit woord</span>
                                    </a>
                                @else
                                    <a href="{{ route('bookmark:create', $article) }}"
                                       id="bookmark-btn-add"
                                       class="btn btn-sm rounded-2 border border-dark-subtle bg-body text-body-emphasis px-2.5 py-1 fw-medium d-inline-flex align-items-center gap-1">
                                        <x-heroicon-o-bookmark class="text-body-secondary" style="width: .85rem; height: .85rem;"/>
                                        <span>bewaar dit woord</span>
                                    </a>
                                @endif
                            @endauth

                            <button type="button"
                                    class="btn btn-sm rounded-2 border border-dark-subtle bg-body text-body-secondary px-2.5 py-1 fw-medium d-inline-flex align-items-center gap-1"
                                    title="Delen"
                                    onclick="event.stopPropagation(); shareWord('{{ $article->word }}', '{{ route('word-information.show', $article) }}')">
                                <x-heroicon-o-share style="width: .85rem; height: .85rem;"/>
                                <span>Delen</span>
                            </button>
                        </div>
                    </div>

                    {{-- Regions --}}
                    @if ($article->regions->isNotEmpty())
                        <div class="d-flex flex-wrap align-items-center gap-1 small text-body-tertiary mt-1 mb-2 position-relative z-2">
                            <x-heroicon-o-map-pin class="flex-shrink-0"
                                                  style="width: .85rem; height: .85rem;"
                                                  aria-hidden="true"/>

                            @foreach ($visibleRegions as $region)
                                <a href="{{ route('region:show', $region) }}"
                                   class="text-body-secondary text-decoration-none hover-underline">
                                    {{ $region->name }}</a>@if (! $loop->last)<span>,</span>@endif
                            @endforeach

                            @if ($hiddenRegions->isNotEmpty())
                                <span class="badge rounded-2 bg-body-tertiary text-body-secondary border border-dark-subtle fw-medium font-monospace ms-1"
                                      style="font-size: .68rem;"
                                      title="{{ $hiddenRegions->pluck('name')->join(', ') }}">
                                    +{{ $hiddenRegions->count() }}
                                </span>
                            @endif
                        </div>
                    @endif

                    {{-- Description --}}
                    <div class="dict-description small text-body-secondary mb-3 mt-1">
                        {!! str($article->description)->words(30)->markdown()->sanitizeHtml() !!}
                    </div>

                    {{-- Footer: badges & stats (left) | approval meter (right) --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top small text-body-tertiary position-relative z-2"
                         style="border-top-style: dashed !important; border-top-color: var(--bs-border-color) !important;">

                        <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3">
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <x:-article-status :article="$article"/>
                            </div>

                            <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                            <span class="d-inline-flex align-items-center gap-1 font-monospace"
                                  style="font-size: .76rem;"
                                  title="Weergaven">
                                <x-heroicon-o-eye class="flex-shrink-0" style="width: .88rem; height: .88rem;" aria-hidden="true"/>
                                <span>{{ toHumanReadableNumber($article->views) }}</span>
                            </span>

                            <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                            <span class="d-inline-flex align-items-center gap-1.5 font-monospace"
                                  style="font-size: .76rem;"
                                  title="Stemmen: {{ $up }} positief, {{ $down }} negatief">
                                <span class="d-inline-flex align-items-center gap-1 text-success">
                                    <x-heroicon-o-hand-thumb-up class="flex-shrink-0" style="width: .85rem; height: .85rem;" aria-hidden="true"/>
                                    <span>{{ toHumanReadableNumber($up) }}</span>
                                </span>

                                <span class="opacity-50 mx-1" aria-hidden="true">/</span>

                                <span class="d-inline-flex align-items-center gap-1 text-danger">
                                    <x-heroicon-o-hand-thumb-down class="flex-shrink-0" style="width: .85rem; height: .85rem;" aria-hidden="true"/>
                                    <span>{{ toHumanReadableNumber($down) }}</span>
                                </span>
                            </span>

                            @if ($article->updated_at)
                                <span class="vr d-none d-sm-inline-block" aria-hidden="true"></span>

                                <time class="d-none d-sm-inline-flex align-items-center gap-1"
                                      style="font-size: .78rem;"
                                      datetime="{{ $article->updated_at->toIso8601String() }}"
                                      title="{{ $article->updated_at->translatedFormat('d M Y H:i') }}">
                                    <x-heroicon-o-clock class="flex-shrink-0" style="width: .85rem; height: .85rem;" aria-hidden="true"/>
                                    <span>{{ $article->updated_at->diffForHumans() }}</span>
                                </time>
                            @endif
                        </div>

                        @if ($approval !== null)
                            <div class="d-inline-flex align-items-center gap-2 font-monospace"
                                 style="font-size: .75rem;"
                                 title="{{ $approval }}% van {{ $votes }} {{ $votes === 1 ? 'stem' : 'stemmen' }} is positief">
                                <span class="fw-semibold {{ $disapproval ? 'text-success' : 'text-body-secondary' }}">
                                    {{ $approval }}%
                                </span>

                                <div class="dict-meter progress-stacked bg-body-secondary">
                                    <div class="progress"
                                         role="progressbar"
                                         aria-label="Positieve stemmen"
                                         aria-valuenow="{{ $approval }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         style="width: {{ $approval }}%">
                                        <div class="progress-bar bg-success"></div>
                                    </div>

                                    <div class="progress"
                                         role="progressbar"
                                         aria-label="Negatieve stemmen"
                                         aria-valuenow="{{ $disapproval }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100"
                                         style="width: {{ $disapproval }}%">
                                        <div class="progress-bar bg-danger"></div>
                                    </div>
                                </div>

                                <span class="fw-semibold {{ $disapproval ? 'text-danger' : 'text-body-secondary' }}">
                                    {{ $disapproval }}%
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    @endforeach
</div>

                                    @else
                                        {{-- ───── Card view ───── --}}
                                        <div class="row g-3">
    @foreach ($relatedArticles as $article)
        @php $excerpt = $excerptFor($article); @endphp

        <div class="col-12 col-md-6 col-xl-4">
            <article class="label-card card rounded-2 border border-dark-subtle bg-body h-100 position-relative overflow-hidden p-3 p-sm-3"
                     style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">

                {{-- Subtiele inktvlek rechtsboven --}}
                <svg class="position-absolute top-0 end-0 ink pe-none"
                     width="112"
                     height="76"
                     viewBox="0 0 112 76"
                     fill="none"
                     preserveAspectRatio="none"
                     aria-hidden="true">
                    <path d="M30 0H112V65C98 70 86 55 67 55C48 55 29 59 24 43C19 27 30 14 30 0Z"
                          fill="currentColor"
                          class="text-dark ink"
                          fill-opacity="0.06"/>
                </svg>

                {{-- Lettertegel + woord --}}
                <div class="d-flex align-items-center gap-3 mb-2 position-relative">
                    <span class="label-tile rounded-2 border border-dark-subtle bg-body-tertiary text-body-emphasis fw-bold font-monospace d-inline-flex align-items-center justify-content-center flex-shrink-0"
                          style="width: 2.5rem; height: 2.5rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);"
                          aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($article->word, 0, 1)) }}
                    </span>

                    <h3 class="h5 fw-bold color-green mb-0 text-truncate">
                        <a href="{{ route('word-information.show', $article) }}"
                           class="stretched-link text-decoration-none text-reset">
                            {{ $article->word }}
                        </a>
                    </h3>
                </div>

                {{-- Korte beschrijving --}}
                @if ($excerpt->isNotEmpty())
                    <p class="label-excerpt text-body-secondary small mb-3 lh-base position-relative">
                        {{ $excerpt }}
                    </p>
                @endif

                {{-- Footer: weergaves + deelactie --}}
                <div class="mt-auto pt-2 d-flex align-items-center justify-content-between small text-body-secondary position-relative z-1"
                     style="border-top: 1px dashed var(--bs-border-color);">
                    <span class="d-inline-flex align-items-center gap-1.5 font-monospace"
                          style="font-size: .78rem;"
                          title="Weergaves">
                        <x-heroicon-o-eye class="text-body-tertiary me-1" style="width: .95rem; height: .95rem;"/>
                        <span>{{ toHumanReadableNumber($article->views) }}</span>
                    </span>

                    <button type="button"
                            class="label-action btn btn-link btn-sm rounded-2 p-1 link-secondary text-decoration-none d-inline-flex align-items-center"
                            title="Link delen of kopiëren"
                            aria-label="Link naar {{ $article->word }} delen of kopiëren"
                            onclick="event.stopPropagation(); shareLink(this, @js($article->word), @js(route('word-information.show', $article)))">
                        <x-heroicon-o-link style="width: .9rem; height: .9rem;"/>
                    </button>
                </div>
            </article>
        </div>
    @endforeach
</div>
                                    @endif

                                    {{-- Footer: range (left) | pagination (right) --}}
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4"
                                         data-prev="{{ $relatedArticles->previousPageUrl() }}"
                                         data-next="{{ $relatedArticles->nextPageUrl() }}">
                                        <div class="small text-body-secondary">
                                            <span class="fw-semibold text-body-emphasis">{{ $relatedArticles->firstItem() }}–{{ $relatedArticles->lastItem() }}</span>
                                            van {{ toHumanReadableNumber($relatedArticles->total()) }} termen
                                        </div>

                                        @if ($relatedArticles->hasPages())
                                            <div>{{ $relatedArticles->onEachSide(2)->links('components.pagination.brutalist-ink') }}</div>
                                        @endif
                                    </div>

                                @else
                                   {{-- ───── Empty state: filtered search vs. label without words ───── --}}
<div class="card rounded-2 border border-dark-subtle bg-body position-relative overflow-hidden"
     style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">

    {{-- Subtiele inktvlek rechtsboven --}}
    <svg class="position-absolute top-0 end-0 pe-none"
         width="140"
         height="96"
         viewBox="0 0 140 96"
         fill="none"
         preserveAspectRatio="none"
         aria-hidden="true">
        <path d="M38 0H140V82C122 88 108 69 84 69C60 69 36 74 30 54C24 34 38 18 38 0Z"
              fill="currentColor"
              class="text-dark"
              fill-opacity="0.06"/>
    </svg>

    {{-- Subtiele inktvlek linksonder --}}
    <svg class="position-absolute bottom-0 start-0 pe-none"
         width="110"
         height="68"
         viewBox="0 0 110 68"
         fill="none"
         preserveAspectRatio="none"
         aria-hidden="true">
        <path d="M0 14C16 9 26 24 44 24C62 24 80 20 84 36C88 50 74 59 72 68H0V14Z"
              fill="currentColor"
              class="text-dark"
              fill-opacity="0.05"/>
    </svg>

    <div class="card-body text-center py-5 px-4 position-relative">
        {{-- Icoonbox in dezelfde subtiel brutalistische stijl --}}
        <div class="rounded-2 bg-body-tertiary border border-dark-subtle text-body-emphasis d-inline-flex align-items-center justify-content-center mb-3 position-relative overflow-hidden"
             style="width: 3.5rem; height: 3.5rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);"
             aria-hidden="true">
            <svg class="position-absolute top-0 end-0 pe-none"
                 width="28"
                 height="24"
                 viewBox="0 0 28 24"
                 fill="none"
                 preserveAspectRatio="none">
                <path d="M9 0H28V19C23 21 20 16 14 16C9 16 5 17 4 12C3 8 9 5 9 0Z"
                      fill="currentColor"
                      class="text-dark"
                      fill-opacity="0.08"/>
            </svg>

            @if ($hasFilter)
                <x-heroicon-o-magnifying-glass class="position-relative" style="width: 1.5rem; height: 1.5rem;"/>
            @else
                <x-heroicon-o-tag class="position-relative text-success" style="width: 1.5rem; height: 1.5rem;"/>
            @endif
        </div>

        @if ($hasFilter)
            <div class="text-uppercase fw-semibold text-body-tertiary mb-1"
                 style="font-size: .68rem; letter-spacing: .1em;">
                Geen resultaten
            </div>

            <h3 class="h5 fw-bold text-body-emphasis mb-2">
                @if ($searchTerm !== '')
                    Geen woorden gevonden voor “{{ $searchTerm }}”
                @else
                    Geen woorden gevonden
                @endif
            </h3>

            <p class="small text-body-secondary mx-auto mb-4 lh-base" style="max-width: 24rem;">
                Er voldoet geen enkel woord in dit label aan je criteria. Wis je filters of zoek in het hele woordenboek.
            </p>

            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                {{-- Primaire actie bij filter: filters wissen --}}
                <a href="{{ $resetUrl }}"
                   class="btn btn-success btn-sm rounded-2 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
                   style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                    <svg class="position-absolute top-0 end-0 pe-none"
                         width="44"
                         height="32"
                         viewBox="0 0 44 32"
                         fill="none"
                         preserveAspectRatio="none"
                         aria-hidden="true">
                        <path d="M12 0H44V27C37 29 33 22 25 22C17 22 9 24 7 17C5 11 12 6 12 0Z"
                              fill="currentColor"
                              class="text-dark"
                              fill-opacity="0.14"/>
                    </svg>
                    <x-heroicon-m-arrow-path class="position-relative" style="width: .9rem; height: .9rem;"/>
                    <span class="position-relative">Filters wissen</span>
                </a>

                {{-- Secundaire actie: breder zoeken --}}
                @if ($searchTerm !== '')
                    <a href="{{ route('search.results', ['zoekterm' => $searchTerm]) }}"
                       class="btn btn-body btn-sm rounded-2 border border-dark-subtle px-3 py-2 fw-medium text-body-emphasis d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
                       style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
                        <svg class="position-absolute bottom-0 start-0 pe-none"
                             width="48"
                             height="30"
                             viewBox="0 0 48 30"
                             fill="none"
                             preserveAspectRatio="none"
                             aria-hidden="true">
                            <path d="M0 6C8 4 12 11 20 11C28 11 36 9 38 16C40 22 33 26 32 30H0V6Z"
                                  fill="currentColor"
                                  class="text-dark"
                                  fill-opacity="0.07"/>
                        </svg>
                        <x-heroicon-o-magnifying-glass class="position-relative text-body-secondary" style="width: .9rem; height: .9rem;"/>
                        <span class="position-relative">Zoek in het hele woordenboek</span>
                    </a>
                @endif
            </div>
        @else
            <div class="text-uppercase fw-semibold text-body-tertiary mb-1"
                 style="font-size: .68rem; letter-spacing: .1em;">
                Leeg label
            </div>

            <h3 class="h5 fw-bold text-body-emphasis mb-2">Nog geen woorden</h3>

            <p class="small text-body-secondary mx-auto mb-4 lh-base" style="max-width: 24rem;">
                Aan dit label zijn nog geen woorden gekoppeld. Ken je een passend woord? Voeg het direct toe.
            </p>

            <a href="{{ route('definitions.create') }}"
               class="btn btn-success btn-sm rounded-2 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
               style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                <svg class="position-absolute top-0 end-0 pe-none"
                     width="54"
                     height="38"
                     viewBox="0 0 54 38"
                     fill="none"
                     preserveAspectRatio="none"
                     aria-hidden="true">
                    <path d="M16 0H54V33C46 36 41 28 31 28C21 28 11 30 9 22C7 14 16 8 16 0Z"
                          fill="currentColor"
                          class="text-dark"
                          fill-opacity="0.14"/>
                </svg>
                <x-heroicon-m-plus class="position-relative" style="width: .95rem; height: .95rem;"/>
                <span class="position-relative">Woord toevoegen</span>
            </a>
        @endif
    </div>
</div>
                                @endif
                            </section>
                        </main>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Native share sheet where available (mobile), otherwise copy the link
        function shareLink(button, title, url) {
            if (navigator.share) {
                navigator.share({ title: title, url: url }).catch(function () {});
                return;
            }

            if (! navigator.clipboard) return;

            navigator.clipboard.writeText(url).then(function () {
                var text = button.querySelector('[data-label]');

                if (text) {
                    var original = text.textContent;
                    text.textContent = 'Link gekopieerd';
                    setTimeout(function () { text.textContent = original; }, 2000);
                } else {
                    button.classList.add('text-success');
                    button.title = 'Gekopieerd';
                    setTimeout(function () {
                        button.classList.remove('text-success');
                        button.title = 'Link delen of kopiëren';
                    }, 1500);
                }
            });
        }

        // Remember the chosen view (list/cards) in this browser
        document.querySelectorAll('[data-view-toggle]').forEach(function (link) {
            link.addEventListener('click', function () {
                try { localStorage.setItem('labelView', link.dataset.viewToggle); } catch (e) {}
            });
        });

        // Keyboard: "/" focuses the search field (opens the filters on mobile), ← / → switch page
        document.addEventListener('keydown', function (event) {
            if (event.metaKey || event.ctrlKey || event.altKey) return;

            var target = event.target;
            if (target.isContentEditable || ['INPUT', 'TEXTAREA', 'SELECT'].indexOf(target.tagName) !== -1) return;

            if (event.key === '/') {
                var input = document.getElementById('label-search');
                if (input) {
                    event.preventDefault();
                    document.getElementById('label-filters').classList.remove('d-none');
                    input.focus();
                    input.select();
                }
                return;
            }

            var pager = document.querySelector('[data-prev], [data-next]');
            if (! pager) return;

            if (event.key === 'ArrowRight' && pager.dataset.next) location.href = pager.dataset.next;
            if (event.key === 'ArrowLeft' && pager.dataset.prev) location.href = pager.dataset.prev;
        });
    </script>
@endsection
