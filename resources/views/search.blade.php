@extends('layouts.application-blank', ['title' => __('pages/search.page-title')])

@section('jumbotron')
    {{-- Hide x-cloak elements until Alpine has booted (placed early to avoid a flash) --}}
    <style>[x-cloak] { display: none !important; }</style>

    @php
        $term          = request()->string('zoekterm')->trim()->toString();
        $inArchive     = request()->boolean('archief');
        $inDescription = request()->boolean('uitgebreid');

        $total      = isset($results) ? $results->total() : 0;
        $hasFilters = $inArchive
            || $inDescription
            || request()->filled('zoekpatroon')
            || request()->filled('sort')
            || request()->filled('filter.published_after');

        $scope = collect([
            $inArchive     ? 'het archief'     : null,
            $inDescription ? 'de beschrijving' : null,
        ])->filter()->join(' en ');
    @endphp

    <div class="bg-light border-0 bg-white shadow-sm px-4 py-4">

        {{-- Row 1: heading (left) | result count (right) --}}
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
            <div class="min-w-0">
                @if ($term !== '')
                    <span class="d-block text-uppercase fw-semibold text-body-tertiary small mb-1" style="letter-spacing: .05em;">
                        Zoekresultaten voor
                    </span>
                    <h1 class="h2 fw-bold text-body-emphasis text-break mb-1">“{{ $term }}”</h1>
                @else
                    <h1 class="h2 fw-bold text-body-emphasis mb-1">Zoek een woord</h1>
                    <p class="text-body-secondary mb-0">Typ een zoekterm om te beginnen.</p>
                @endif

                @if ($term !== '' && $scope !== '')
                    <p class="small text-body-secondary mb-0 d-inline-flex align-items-center gap-1">
                        <x-heroicon-o-funnel class="icon-sm"/> Ook zoeken in {{ $scope }}
                    </p>
                @endif
            </div>

            @if ($term !== '')
                <div class="text-sm-end">
                    <div class="display-6 fw-bold lh-1 {{ $total > 0 ? 'color-green' : 'text-body-tertiary' }}">
                        {{ toHumanReadableNumber($total) }} {{ $total === 1 ? 'resultaat' : 'resultaten' }}
                    </div>
                    <div class="small text-body-secondary mt-1">
                        @if ($total > 1)
                            <span class="text-body-tertiary">
                                · <span class="fw-medium text-body-secondary">{{ $results->firstItem() }}–{{ $results->lastItem() }}</span> getoond
                            </span>

                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Row 2: search form --}}
        <form action="{{ route('search.results') }}"
              method="GET"
              role="search"
              x-data="{
                  term: @js($term),
                  key: 'searchHistory',

                  // Save the term of this page load in the shared history (newest first, max 5).
                  // Doing it on load also covers searches started from other forms on the site.
                  save(t) {
                      t = (t || '').trim();
                      if (! t) return;
                      try {
                          const list = JSON.parse(localStorage.getItem(this.key) || '[]')
                              .filter(x => x.toLowerCase() !== t.toLowerCase());
                          list.unshift(t);
                          localStorage.setItem(this.key, JSON.stringify(list.slice(0, 5)));
                      } catch (e) {}
                  },

                  init() {
                      // Only remember searches that actually found something
                      this.save(@js($total > 0 ? $term : ''));
                  },

                  // Re-run the search when a filter changes (only if there is a term)
                  refresh(form) {
                      if (this.term.trim()) form.requestSubmit();
                  },
              }"
              {{-- Press "/" anywhere on the page to jump to the search field --}}
              x-on:keydown.window.slash="
                  if (! ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                      $event.preventDefault();
                      $refs.term.focus();
                      $refs.term.select();
                  }">

            {{-- Keep the sidebar's sort and date filter when the form is resubmitted --}}
            @if (request()->filled('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif
            @if (request()->filled('filter.published_after'))
                <input type="hidden" name="filter[published_after]" value="{{ request('filter.published_after') }}">
            @endif

            <div class="input-group">
                <label for="search-pattern" class="visually-hidden">Zoekpatroon</label>
                <select id="search-pattern"
                        name="zoekpatroon"
                        class="form-select w-auto flex-grow-0 bg-white"
                        x-on:change="refresh($el.form)">
                    @foreach ($searchPatterns as $searchPattern)
                        <option value="{{ $searchPattern->value }}"
                            @selected(request('zoekpatroon') === $searchPattern->value)>
                            {{ $searchPattern->getLabel() }}
                        </option>
                    @endforeach
                </select>

                <label for="search-term" class="visually-hidden">Zoekterm</label>
                <input id="search-term"
                       x-ref="term"
                       x-model="term"
                       type="search"
                       name="zoekterm"
                       placeholder="Uw zoekterm"
                       autocomplete="off"
                       class="form-control bg-white">

                {{-- "/" hint, hidden once there is text (.important beats the d-md-inline-flex utility) --}}
                <span class="input-group-text bg-white d-none d-md-inline-flex"
                      x-show.important="! term"
                      title="Druk op / om te zoeken">
                    <kbd class="bg-body-secondary border border-secondary  text-body-secondary fw-normal">shift + /</kbd>
                </span>

                <button type="submit" class="btn btn-dark d-inline-flex align-items-center gap-1 px-3">
                    <x-heroicon-o-magnifying-glass class="icon me-1"/>
                    <span class="d-none d-sm-inline">{{ __('components/search-form.buttons.submit') }}</span>
                </button>
            </div>

            {{-- Row 3: scope chips (left) | reset (right) --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="small text-body-secondary">Zoeken in:</span>

                    <input type="checkbox" class="btn-check" id="archive" name="archief" value="1" autocomplete="off" @checked($inArchive) x-on:change="refresh($el.form)">
                    <label for="archive" @class(['btn btn-sm btn-outline-dark rounded-3 py-0 px-2', 'shadow-sm' => $inArchive])caria-pressed="{{ $inArchive ? 'true' : 'false' }}">
                        <x-heroicon-o-archive-box class="icon me-1"/> archief
                    </label>

                    <input type="checkbox" class="btn-check" id="description" name="uitgebreid" value="1" autocomplete="off" @checked($inDescription) x-on:change="refresh($el.form)">
                    <label for="description" @class(['btn btn-sm btn-outline-dark rounded-3 py-0 px-2', 'shadow-sm' => $inDescription]) aria-pressed="{{ $inDescription ? 'true' : 'false' }}">
                        <x-heroicon-o-bars-4 class="icon me-1"/> beschrijving
                    </label>
                </div>

                @if ($hasFilters)
                    <a href="{{ route('search.results', array_filter(['zoekterm' => $term])) }}"
                       class="small text-decoration-none text-danger d-inline-flex align-items-center gap-1">
                        <x-heroicon-o-x-mark class="icon-sm"/> Filters wissen
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if (flash()->message)
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center gap-2 mt-3 mb-0" role="alert">
            <x-heroicon-o-bell-alert class="icon flex-shrink-0"/>
            <div>{{ flash()->message }}</div>
        </div>
    @endif
@endsection

@section('content')
    @php
        $term  = request()->string('zoekterm')->trim()->toString();
        $total = isset($results) ? $results->total() : 0;
    @endphp

    <div class="container-fluid">

        @if ($term === '' || $total === 0)

            {{-- No search term, or nothing found --}}
            {{-- Empty state: shown when there is no search term or nothing was found --}}
            @php
                $term          = request()->string('zoekterm')->trim()->toString();
                $inArchive     = request()->boolean('archief');
                $inDescription = request()->boolean('uitgebreid');
                $total         = isset($results) ? $results->total() : 0;

                $noTerm    = $term === '';
                $noResults = ! $noTerm && $total === 0;

                $hasPublishedFilter = request()->filled('filter.published_after');
                $publishedAfter     = $hasPublishedFilter
                    ? rescue(fn () => \Carbon\Carbon::parse(request('filter.published_after'))->format('d/m/Y'), null, false)
                    : null;

                $randomArticles = $randomArticles ?? collect();
                $suggestions    = $suggestions ?? [];
            @endphp

            @if ($noTerm || $noResults)
                <div class="card bg-sidenav border-0 shadow-sm overflow-hidden my-4"
                    aria-live="polite"
                    x-data="{
                        recent: [],
                        key: 'searchHistory',
                        baseUrl: @js(route('search.results')),
                        init() {
                            try { this.recent = JSON.parse(localStorage.getItem(this.key) || '[]'); } catch (e) {}
                        },
                        clear() {
                            try { localStorage.removeItem(this.key); } catch (e) {}
                            this.recent = [];
                        },
                    }">
                    <div class="card-body p-4 p-md-5">
                        <div class="row g-5">

                            {{-- ───── Left: message, actions, tips ───── --}}
                            <div class="col-lg-8">
                                <div class="mb-4 text-start">

                                    @if ($noTerm)
                                        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill small fw-bold text-uppercase">Zoeken</span>
                                        <h2 class="h2 fw-bold mb-3">Waar ben je naar op zoek?</h2>
                                        <p class="text-muted lead fs-6 mb-4">
                                            Zoek op een woord of begrip in het Vlaams Woordenboek. Met het zoekpatroon en de filters verfijn je je zoekopdracht.
                                        </p>
                                    @else
                                        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill small fw-bold text-uppercase">Niet gevonden</span>
                                        <h2 class="h2 fw-bold mb-3 text-break">“{{ $term }}”</h2>
                                        <p class="text-muted lead fs-6 mb-4">
                                            @if ($hasPublishedFilter)
                                                @if ($publishedAfter)
                                                    Er zijn sinds <strong>{{ $publishedAfter }}</strong> geen nieuwe termen toegevoegd die aan je criteria voldoen.
                                                @else
                                                    Er zijn geen termen gevonden die aan je criteria voldoen.
                                                @endif
                                            @else
                                                Deze term is nog niet toegevoegd aan het Vlaams Woordenboek. Als een door de gemeenschap gedreven platform zijn we afhankelijk van bijdragers/lezers zoals jij.
                                            @endif
                                        </p>
                                    @endif

                                    {{-- Did-you-mean (only when the controller provides suggestions) --}}
                                    @if ($noResults && count($suggestions) > 0)
                                        <div class="mb-4">
                                            <div class="small text-muted mb-2">Bedoelde je misschien:</div>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($suggestions as $suggestion)
                                                    <a href="{{ route('search.results', ['zoekterm' => $suggestion]) }}"
                                                    class="btn btn-white btn-sm border bg-white shadow-sm px-3 rounded-pill hover-lift">
                                                        {{ $suggestion }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    <div class="d-flex flex-wrap gap-3">
                                        @if ($noTerm)
                                            <button type="button"
                                                    class="btn btn-primary px-4 py-2 fw-bold shadow-sm"
                                                    x-on:click="document.getElementById('search-term')?.focus()">
                                                <x-heroicon-o-magnifying-glass class="icon me-2"/> Begin met zoeken
                                            </button>
                                        @elseif ($hasPublishedFilter)
                                            <a href="{{ request()->fullUrlWithQuery(['filter' => array_merge(request('filter', []), ['published_after' => null]), 'page' => null]) }}"
                                            class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                                                <x-heroicon-o-arrow-uturn-left class="icon me-2"/> Verwijder publicatie filter
                                            </a>
                                        @else
                                            <a href="{{ route('definitions.create', ['woord' => $term]) }}"
                                            class="btn btn-primary px-4 py-2 fw-bold shadow-sm">
                                                <x-heroicon-o-document-plus class="icon me-2"/> Dien het in als suggestie
                                            </a>
                                        @endif

                                        @if (app(\App\Settings\VolunteerSettings::class)->pageActive)
                                            <a href="{{ route('support.volunteers') }}"
                                            class="btn btn-outline-dark px-4 py-2 fw-bold shadow-sm">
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
                                            <div class="d-flex gap-2">
                                                <x-heroicon-o-adjustments-horizontal class="icon text-primary flex-shrink-0 mt-1"/>
                                                <div>
                                                    <h6 class="fw-bold mb-1 small text-dark">Zoekmethode</h6>
                                                    <p class="small text-muted mb-0">
                                                        Zet de filter op <strong>"Bevat"</strong> voor bredere resultaten als exact niet werkt.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="d-flex gap-2">
                                                <x-heroicon-o-archive-box class="icon text-primary flex-shrink-0 mt-1"/>
                                                <div>
                                                    <h6 class="fw-bold mb-1 small text-dark">Check het Archief</h6>
                                                    <p class="small text-muted mb-0">
                                                        Veel oudere of minder courante woorden staan in ons <strong>Archief</strong>.
                                                        @if ($noResults && ! $inArchive)
                                                            <a href="{{ request()->fullUrlWithQuery(['archief' => 1, 'page' => null]) }}"
                                                            class="fw-bold text-decoration-none">Zoek nu ook in het archief</a>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="d-flex gap-2">
                                                <x-heroicon-o-pencil class="icon text-primary flex-shrink-0 mt-1"/>
                                                <div>
                                                    <h6 class="fw-bold mb-1 small text-dark">Let op spelling</h6>
                                                    <p class="small text-muted mb-0">
                                                        Zoek op de <strong>stam</strong> van het woord of probeer een variant (bijv. 'ou' ipv 'au').
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="d-flex gap-2">
                                                <x-heroicon-o-document-text class="icon text-primary flex-shrink-0 mt-1"/>
                                                <div>
                                                    <h6 class="fw-bold mb-1 small text-dark">Zoek in beschrijving</h6>
                                                    <p class="small text-muted mb-0">
                                                        Activeer de optie om ook in <strong>definities</strong> te zoeken naar termen.
                                                        @if ($noResults && ! $inDescription)
                                                            <a href="{{ request()->fullUrlWithQuery(['uitgebreid' => 1, 'page' => null]) }}"
                                                            class="fw-bold text-decoration-none">Zoek nu ook in de beschrijving</a>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>

                            {{-- ───── Right: discovery ───── --}}
                            <div class="col-lg-4">
                                <div class="p-4 bg-white rounded-4 border border-white shadow-sm">

                                    {{-- Recent searches (this browser only, same key as the sidebar) --}}
                                    <div class="mb-4 pb-4" style="border-bottom: 1px dashed var(--bs-border-color);"
                                        x-show="recent.length" x-cloak>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <x-heroicon-o-clock class="icon me-2 text-primary"/> Recent gezocht
                                            </h6>

                                            <button type="button" x-on:click="clear()" class="btn btn-link text-danger p-0 text-decoration-none" style="font-size: .8rem;">
                                                <x-heroicon-o-trash class="icon-sm me-1"/> Wissen
                                            </button>
                                        </div>

                                        <div class="d-flex flex-wrap gap-2">
                                            <template x-for="item in recent" :key="item">
                                                <a :href="baseUrl + '?zoekterm=' + encodeURIComponent(item)"
                                                class="btn btn-white btn-sm border bg-white shadow-sm px-3 rounded-pill hover-lift">
                                                    <x-heroicon-o-magnifying-glass class="icon me-1"/> <span x-text="item"></span>
                                                </a>
                                            </template>
                                        </div>
                                    </div>

                                    {{-- Random words --}}
                                    @if ($randomArticles->isNotEmpty())
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <h6 class="fw-bold mb-0 text-dark">
                                                <x-heroicon-o-arrows-right-left class="icon me-2 text-primary"/> Ontdek eens een Vlaams woord
                                            </h6>
                                            <span class="badge bg-white text-muted border fw-normal">Willekeurig</span>
                                        </div>

                                        <div class="d-flex flex-wrap gap-2 mb-4">
                                            @foreach ($randomArticles as $article)
                                                <a href="{{ route('word-information.show', $article) }}"
                                                class="btn btn-white btn-sm border bg-white shadow-sm px-3 rounded-pill hover-lift cursor-pointer">
                                                    <x-heroicon-o-document-text class="icon me-1"/>{{ $article->word }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif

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
            @endif


        @else

            <div class="row my-4 pb-2">

                {{-- MAIN COLUMN: first on mobile, right-hand side from md up --}}
                <div class="col-12 col-md-9 order-md-last">
                    @include('components.definitions._region-bar', ['regions' => $regions])
                    <hr style="border-style: dashed;">

                    @include('components.definitions.results', ['results' => $results])
                    @include('components.definitions.pagination', ['results' => $results])
                </div>

                {{-- SIDEBAR: last on mobile, left-hand side from md up (collapsible on mobile) --}}
                @php
                    $term = request()->string('zoekterm')->trim()->toString();

                    // ── Active sidebar filters (sort + publication date) ──
                    $sortParam     = request('sort');
                    $sortKey       = $sortParam ? ltrim($sortParam, '-') : null;
                    $sortLabels = [
                        'alfabetisch' => __('pages/search.sidenav.sort.alphabetical'),
                        'publicatie'  => __('pages/search.sidenav.sort.publication-date'),
                        'weergaves'   => __('pages/search.sidenav.sort.views'),
                    ];

                    $activeSorts = collect(explode(',', (string) request('sort')))
                        ->map(fn ($s) => trim($s))
                        ->filter(fn ($s) => isset($sortLabels[ltrim($s, '-')]))
                        ->values();

                    $hasDateFilter = request()->filled('filter.published_after');
                    $dateLabel     = $hasDateFilter
                        ? rescue(fn () => 'Sinds '.\Carbon\Carbon::parse(request('filter.published_after'))->format('d/m/Y'), null, false)
                        : null;

                    $activeCount = $activeSorts->count() + (int) ($dateLabel !== null);

                    $viewsDescending = $sortParam === '-weergaves';
                @endphp

                @once
                    <style>
                        /* Calmer, consistent rows for the sidebar links (scoped to the sidebar) */
                        .search-side .filter-link {
                            display: flex; align-items: center;
                            padding: .3rem .5rem; margin-inline: -.5rem;
                            border-radius: .5rem;
                            transition: background-color .15s;
                        }
                        .search-side .filter-link:hover { background-color: var(--bs-light); }

                        .search-side .side-title {
                            font-size: .7rem; letter-spacing: .06em;
                        }

                        /* History row: arrow only on hover */
                        .search-side .history-row .history-arrow { opacity: 0; transition: opacity .15s; }
                        .search-side .history-row:hover .history-arrow,
                        .search-side .history-row:focus-visible .history-arrow { opacity: 1; }
                    </style>
                @endonce

                <aside class="col-12 col-md-3 search-side" x-data="{ open: false }">

                    {{-- Mobile: collapsible, so the results stay the focus --}}
                    <button type="button"
                            class="btn btn-white border bg-white shadow-sm w-100 d-md-none d-flex align-items-center justify-content-between mb-3"
                            x-on:click="open = ! open"
                            x-bind:aria-expanded="open.toString()">
                        <span class="d-inline-flex align-items-center gap-2 fw-semibold">
                            <x-heroicon-o-adjustments-horizontal class="icon"/> Sorteren &amp; filters
                            @if ($activeCount > 0)
                                <span class="badge rounded-pill bg-primary">{{ $activeCount }}</span>
                            @endif
                        </span>
                        <x-heroicon-m-chevron-down class="icon-sm" style="transition: transform .15s;" x-bind:style="open ? 'transform: rotate(180deg)' : ''"/>
                    </button>

                    <div x-bind:class="open ? '' : 'd-none d-md-block'">
                        <div class="sticky-top d-flex flex-column gap-3 p-1 m-n1"
                            style="top: 1rem; z-index: 900; max-height: calc(100vh - 2rem); overflow-y: auto; scrollbar-width: thin;">

                            {{-- ───── Card 1: refine (active filters, sort, date, library) ───── --}}
                            <div class="card bg-white border-0 shadow-sm rounded-3">
                                <div class="card-body p-3">

                                    {{-- Active filters: visible state + one-click removal --}}
                                    @if ($activeCount > 0)
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="side-title text-uppercase fw-bold text-muted">
                                                    <x-heroicon-o-funnel class="icon-sm color-green me-1"/> Actieve filters
                                                </span>
                                                <a href="{{ request()->fullUrlWithoutQuery(['sort', 'filter', 'page']) }}" class="small text-decoration-none text-danger">
                                                    <x-heroicon-o-x-mark class="icon-sm me-1"/> resetten
                                                </a>
                                            </div>

                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($activeSorts as $i => $sort)
                                                    @php($rest = $activeSorts->reject(fn ($s) => $s === $sort)->values())

                                                    <a href="{{ request()->fullUrlWithQuery(['sort' => $rest->isEmpty() ? null : $rest->implode(','), 'page' => null]) }}"
                                                    class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-medium text-decoration-none d-inline-flex align-items-center gap-1 py-2 px-2"
                                                    title="Sortering verwijderen">
                                                        @if ($activeSorts->count() > 1)<span class="fw-bold">{{ $i + 1 }}.</span>@endif
                                                        {{ $sortLabels[ltrim($sort, '-')] }} {{ str_starts_with($sort, '-') ? '↓' : '↑' }}
                                                        <x-heroicon-m-x-mark class="icon-xs"/>
                                                    </a>
                                                @endforeach

                                                @if ($dateLabel)
                                                    <a href="{{ request()->fullUrlWithQuery(['filter' => array_merge((array) request('filter', []), ['published_after' => null]), 'page' => null]) }}"
                                                    class="badge rounded-pill bg-primary bg-opacity-10 text-primary fw-medium text-decoration-none d-inline-flex align-items-center gap-1 py-2 px-2"
                                                    title="Datumfilter verwijderen">
                                                        {{ $dateLabel }}
                                                        <x-heroicon-m-x-mark class="icon-xs"/>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>

                                        <hr class="my-3 opacity-50" style="border-style: dashed;">
                                    @endif

                                    {{-- Sort --}}
                                    <div class="d-flex flex-column">
                                        <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                            <x-heroicon-o-adjustments-horizontal class="icon-sm color-green me-1"/> Sorteren op
                                        </span>

                    <x-sort-toggle field="alfabetisch">{{ __('pages/search.sidenav.sort.alphabetical') }}</x-sort-toggle>
                    <x-sort-toggle field="publicatie">{{ __('pages/search.sidenav.sort.publication-date') }}</x-sort-toggle>
                    <x-sort-toggle field="weergaves" desc-first>{{ __('pages/search.sidenav.sort.views') }}</x-sort-toggle>
                </div>

                                    <hr class="my-3 opacity-50" style="border-style: dashed;">

                                    {{-- Publication date --}}
                                    <div>
                                        <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                            <x-heroicon-o-calendar-days class="icon-sm color-green me-1"/> {{ __('pages/search.sidenav.filters.heading') }}
                                        </span>

                                        <div class="d-flex flex-column">
                                            <x-filter-link field="published_after" value="{{ now()->subWeek()->format('Y-m-d') }}" class="filter-link">
                                                {{ __('pages/search.sidenav.filters.last-week') }}
                                            </x-filter-link>

                                            <x-filter-link field="published_after" value="{{ now()->subMonth()->format('Y-m-d') }}" class="filter-link">
                                                {{ __('pages/search.sidenav.filters.last-month') }}
                                            </x-filter-link>

                                            <x-filter-link field="published_after" value="{{ now()->subYear()->format('Y-m-d') }}" class="filter-link">
                                                {{ __('pages/search.sidenav.filters.last-year') }}
                                            </x-filter-link>
                                        </div>
                                    </div>

                                    {{-- Library (logged-in users) --}}
                                    @auth
                                        <hr class="my-3 opacity-50" style="border-style: dashed;">

                                        <div>
                                            <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1 mb-2">
                                                <x-heroicon-o-book-open class="icon-sm color-green me-1"/> Bibliotheek
                                            </span>

                                            <div class="d-flex flex-column">
                                                <a href="{{ route('suggestions:index') }}" class="filter-link justify-content-between">
                                                    <span class="d-inline-flex align-items-center">
                                                        <x-heroicon-o-pencil-square class="icon me-2"/>{{ __('pages/search.sidenav.my-suggestions') }}
                                                    </span>
                                                    <span class="badge rounded-pill bg-body-secondary text-body-secondary fw-medium">
                                                        {{ auth()->user()->suggestions()->count() }}
                                                    </span>
                                                </a>

                                                <a href="{{ route('bookmarks:index') }}" class="filter-link justify-content-between">
                                                    <span class="d-inline-flex align-items-center">
                                                        <x-heroicon-o-bookmark class="icon me-2"/>{{ __('pages/search.sidenav.my-saved-words') }}
                                                    </span>
                                                    <span class="badge rounded-pill bg-body-secondary text-body-secondary fw-medium">
                                                        {{ auth()->user()->bookmarks()->count() }}
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endauth
                                </div>
                            </div>

                            {{-- ───── Card 2: recent searches (history is saved by the search form in the jumbotron) ───── --}}
                            <div class="card bg-white border-0 shadow-sm rounded-3"
                                x-data="{
                                    history: [],
                                    key: 'searchHistory',
                                    baseUrl: @js(route('search.results')),
                                    init() {
                                        try { this.history = JSON.parse(localStorage.getItem(this.key) || '[]'); } catch (e) {}
                                    },
                                    clear() {
                                        try { localStorage.removeItem(this.key); } catch (e) {}
                                        this.history = [];
                                    },
                                }"
                                x-show="history.length > 0" x-cloak>
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="side-title text-uppercase fw-bold text-muted d-flex align-items-center gap-1">
                                            <x-heroicon-o-clock class="icon-sm color-green me-1"/> Recent gezocht
                                        </span>
                                        <button type="button" x-on:click="clear()"
                                                class="btn btn-link p-0 small text-danger text-decoration-none">
                                                <x-heroicon-o-trash class="icon-sm me-1"/> Wissen
                                            </button>
                                    </div>

                                    <div class="d-flex flex-column">
                                        <template x-for="item in history" :key="item">
                                            <a :href="baseUrl + '?zoekterm=' + encodeURIComponent(item)"
                                            class="filter-link history-row justify-content-between">
                                                <span class="text-truncate" x-text="item"></span>
                                                <x-heroicon-o-arrow-up-left class="history-arrow icon-sm text-muted flex-shrink-0 ms-2"/>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            {{-- ───── Card 3: one calm call to action (suggestion + volunteers) ───── --}}
                            <div class="card border-0 rounded-3 bg-primary bg-opacity-10">
                                <div class="card-body p-3">
                                    <h6 class="fw-bold text-dark mb-1">Niet gevonden wat je zocht?</h6>
                                    <p class="small text-muted mb-3">
                                        Help ons het woordenboek uit te breiden.
                                    </p>

                                    <a href="{{ route('definitions.create') }}" class="btn btn-primary btn-sm fw-medium w-100">
                                        <x-heroicon-o-plus class="icon me-1" style="width: 16px;"/>
                                        {{ __('pages/search.sidenav.buttons.submit-suggestion') }}
                                    </a>

                                    @if (app(\App\Settings\VolunteerSettings::class)->pageActive)
                                        <a href="{{ route('support.volunteers') }}"
                                        class="d-inline-flex align-items-center gap-1 small fw-medium text-decoration-none mt-3">
                                            <x-heroicon-o-user-plus class="icon-sm"/>
                                            {{ __('components/volunteer-callout.action') }}
                                        </a>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </aside>
            </div>

        @endif
    </div>
@endsection

@section('scripts')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        function shareWord(title, url) {
            if (navigator.share) {
                navigator.share({ title: title, url: url }).catch(console.error);
            } else {
                // Fallback for browsers that don't support it: copy the link
                navigator.clipboard.writeText(url);
                alert('Link gekopieerd naar klembord!');
            }
        }
    </script>
@endsection
