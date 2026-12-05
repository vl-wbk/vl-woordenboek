@extends('layouts.application-blank', ['title' => 'Labels Overzicht'])

@once
    <style>
        .ink-blob {
            opacity: 1;
            transition: opacity .2s ease, transform .2s ease;
        }

        .ink-blob path {
            fill-opacity: .06;
            transition: fill-opacity .2s ease;
        }

        :is(.card, .btn, .ink-host):hover .ink-blob,
        :is(.card, .btn, .ink-host):focus-within .ink-blob {
            transform: scale(1.04);
        }

        :is(.card, .btn, .ink-host):hover .ink-blob path,
        :is(.card, .btn, .ink-host):focus-within .ink-blob path {
            fill-opacity: .14;
        }

        .ink-card {
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        }

        .ink-card:hover {
            transform: translate(-1px, -1px);
            box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .20) !important;
            border-color: var(--bs-dark) !important;
        }

        .label-excerpt-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endonce

@section('content')
    {{-- ───── Uitgebreide Hero Sectie ───── --}}
    @php
        $activeSort = request('sortering', 'naam');
        $hasActiveFilters = filled(request('zoekterm')) || $activeSort !== 'naam';
        $randomLabel = $labels->isNotEmpty() ? $labels->random() : null;
    @endphp

    <section class="border-bottom position-relative overflow-hidden ink-host"
            style="background: linear-gradient(180deg, rgba(var(--bs-success-rgb), .08) 0%, rgba(var(--bs-body-bg-rgb), 1) 100%);">

        {{-- Grote achtergrond-inktvlek rechtsboven --}}
        <svg class="position-absolute top-0 end-0 ink-blob pe-none"
            width="260"
            height="165"
            viewBox="0 0 260 165"
            fill="none"
            preserveAspectRatio="none"
            style="transform-origin: top right;"
            aria-hidden="true">
            <path d="M74 0H260V138C227 149 201 115 156 115C111 115 66 123 54 89C42 55 74 28 74 0Z"
                fill="currentColor"
                class="text-dark"/>
        </svg>

        {{-- Subtiele inktvlek linksonder --}}
        <svg class="position-absolute bottom-0 start-0 ink-blob pe-none"
            width="170"
            height="95"
            viewBox="0 0 170 95"
            fill="none"
            preserveAspectRatio="none"
            style="transform-origin: bottom left;"
            aria-hidden="true">
            <path d="M0 19C25 12 40 34 68 34C96 34 124 28 130 50C136 70 114 82 111 95H0V19Z"
                fill="currentColor"
                class="text-dark"/>
        </svg>

        <div class="container-fluid py-5 position-relative">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">

                    {{-- Breadcrumb --}}
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb small mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ url('/') }}"
                                class="text-decoration-none text-body-secondary d-inline-flex align-items-center gap-1">
                                    <x-heroicon-o-home style="width: .85rem; height: .85rem;"/>
                                    <span>Home</span>
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-body-emphasis fw-medium" aria-current="page">
                                Labels
                            </li>
                        </ol>
                    </nav>

                    {{-- Titel + Actieknoppen (links) | Statistiekenkaart (rechts) --}}
                    <div class="row align-items-start justify-content-between g-4 mb-4">
                        <div class="col-lg-7">
                            <div class="d-flex align-items-start gap-3 gap-sm-4">
                                <div class="rounded-3 bg-success-subtle text-success-emphasis d-none d-sm-inline-flex align-items-center justify-content-center flex-shrink-0 border border-success-subtle"
                                    style="width: 3.75rem; height: 3.75rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);"
                                    aria-hidden="true">
                                    <x-heroicon-o-tag style="width: 1.65rem; height: 1.65rem;"/>
                                </div>

                                <div class="min-w-0">
                                    <div class="text-uppercase fw-semibold text-success mb-1"
                                        style="font-size: .7rem; letter-spacing: .1em;">
                                        Classificatie &amp; archief
                                    </div>

                                    <h1 class="display-5 fw-bold text-body-emphasis mb-2 special-elite-regular">Labels</h1>

                                    <p class="fs-6 text-body-secondary mb-0 lh-base">
                                        Een gestructureerd overzicht van alle taalkundige classificaties, thema’s en metadata in het woordenboek.
                                    </p>

                                    {{-- Actieknoppen in de hero --}}
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-4">
                                        @if ($randomLabel)
                                            <a href="{{ route('label:show', $randomLabel) }}"
                                            class="btn btn-success btn-sm rounded-3 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
                                            style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                                                <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                                    width="48"
                                                    height="34"
                                                    viewBox="0 0 48 34"
                                                    fill="none"
                                                    preserveAspectRatio="none"
                                                    style="transform-origin: top right;"
                                                    aria-hidden="true">
                                                    <path d="M14 0H48V29C41 31 36 24 27 24C18 24 10 26 8 19C6 12 14 7 14 0Z"
                                                        fill="currentColor"
                                                        class="text-dark"/>
                                                </svg>
                                                <x-heroicon-o-light-bulb class="position-relative me-1" style="width: .95rem; height: .95rem;"/>
                                                <span class="position-relative">Verras me met een label</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('definitions.create') }}"
                                        class="btn btn-body btn-sm rounded-3 border border-dark-subtle px-3 py-2 fw-medium text-body-emphasis d-inline-flex align-items-center gap-1.5 position-relative overflow-hidden"
                                        style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
                                            <svg class="position-absolute bottom-0 start-0 ink-blob pe-none"
                                                width="52"
                                                height="32"
                                                viewBox="0 0 52 32"
                                                fill="none"
                                                preserveAspectRatio="none"
                                                style="transform-origin: bottom left;"
                                                aria-hidden="true">
                                                <path d="M0 6C8 4 13 12 22 12C31 12 40 10 42 18C44 24 37 29 36 32H0V6Z"
                                                    fill="currentColor"
                                                    class="text-dark"/>
                                            </svg>
                                            <x-heroicon-m-plus class="position-relative text-body-secondary me-1" style="width: .95rem; height: .95rem;"/>
                                            <span class="position-relative">Woord toevoegen</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Uitgebreide Statistiekenkaart rechts --}}
                        <div class="col-lg-5 text-lg-end">
                            <div class="card rounded-4 border border-dark-subtle bg-body d-inline-block text-start position-relative overflow-hidden"
                                style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">
                                <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                    width="112"
                                    height="72"
                                    viewBox="0 0 112 72"
                                    fill="none"
                                    preserveAspectRatio="none"
                                    style="transform-origin: top right;"
                                    aria-hidden="true">
                                    <path d="M30 0H112V61C98 66 86 52 67 52C48 52 29 56 24 41C19 26 30 13 30 0Z"
                                        fill="currentColor"
                                        class="text-dark"/>
                                </svg>

                                <div class="card-body p-3 d-flex align-items-center position-relative">
                                    <div class="pe-3 pe-sm-4 border-end">
                                        <span class="text-uppercase fw-semibold text-body-tertiary d-block mb-1"
                                            style="font-size: .68rem; letter-spacing: .08em;">
                                            Labels
                                        </span>
                                        <span class="h4 mb-0 fw-bold font-monospace text-body-emphasis">
                                            {{ $labels->total() }}
                                        </span>
                                    </div>

                                    <div class="px-3 px-sm-4 border-end">
                                        <span class="text-uppercase fw-semibold text-body-tertiary d-block mb-1"
                                            style="font-size: .68rem; letter-spacing: .08em;">
                                            Koppelingen
                                        </span>
                                        <span class="h4 mb-0 fw-bold font-monospace text-success">
                                            {{ $totalArticlesCount }}
                                        </span>
                                    </div>

                                    <div class="ps-3 ps-sm-4">
                                        <span class="text-uppercase fw-semibold text-body-tertiary d-block mb-1"
                                            style="font-size: .68rem; letter-spacing: .08em;">
                                            Pagina
                                        </span>
                                        <span class="h4 mb-0 fw-bold font-monospace text-body-emphasis">
                                            {{ $labels->currentPage() }}<span class="fs-6 fw-normal text-body-tertiary">/{{ $labels->lastPage() }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Zoek-, Sorteer- & Snel-filterpaneel --}}
                    <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden"
                        style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">
                        <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                            width="135"
                            height="86"
                            viewBox="0 0 135 86"
                            fill="none"
                            preserveAspectRatio="none"
                            style="transform-origin: top right;"
                            aria-hidden="true">
                            <path d="M36 0H135V73C117 79 104 62 81 62C58 62 34 66 29 48C24 30 36 16 36 0Z"
                                fill="currentColor"
                                class="text-dark"/>
                        </svg>

                        <div class="card-body p-3 p-sm-4 position-relative">
                            <form action="{{ url()->current() }}" method="GET" class="row g-2 g-md-3 align-items-center">
                                <div class="col-12 col-md-7">
                                    <label for="labelSearchInput" class="visually-hidden">Doorzoek het archief</label>
                                    <div class="input-group">
                                        <span class="input-group-text rounded-start-3 border-dark-subtle bg-body-tertiary text-body-secondary">
                                            <x-heroicon-o-magnifying-glass style="width: 1rem; height: 1rem;"/>
                                        </span>
                                        <input type="text"
                                            id="labelSearchInput"
                                            name="zoekterm"
                                            value="{{ request('zoekterm') }}"
                                            class="form-control rounded-end-3 border-dark-subtle bg-body"
                                            placeholder="Zoek op labelnaam of beschrijving...">
                                    </div>
                                </div>

                                <div class="col-12 col-sm-7 col-md-3">
                                    <label for="labelSortSelect" class="visually-hidden">Sortering</label>
                                    <select id="labelSortSelect"
                                            name="sortering"
                                            class="form-select rounded-3 border-dark-subtle bg-body"
                                            onchange="this.form.submit()">
                                        <option value="naam" @selected($activeSort === 'naam')>Alfabetisch (A-Z)</option>
                                        <option value="woorden" @selected($activeSort === 'woorden')>Meeste woorden</option>
                                        <option value="recent" @selected($activeSort === 'recent')>Laatst gewijzigd</option>
                                    </select>
                                </div>

                                <div class="col-12 col-sm-5 col-md-2">
                                    <button type="submit"
                                            class="btn btn-dark rounded-3 border border-dark w-100 fw-semibold d-inline-flex align-items-center justify-content-center position-relative overflow-hidden"
                                            style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                                        <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                            width="44"
                                            height="30"
                                            viewBox="0 0 44 30"
                                            fill="none"
                                            preserveAspectRatio="none"
                                            style="transform-origin: top right;"
                                            aria-hidden="true">
                                            <path d="M12 0H44V25C37 27 33 21 25 21C17 21 9 23 7 17C5 11 12 6 12 0Z"
                                                fill="currentColor"
                                                class="text-dark"/>
                                        </svg>
                                        <span class="position-relative">Filteren</span>
                                    </button>
                                </div>
                            </form>

                            {{-- Snel-filterchips & reset --}}
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top"
                                style="border-top-style: dashed !important;">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="text-uppercase fw-semibold text-body-tertiary me-1"
                                        style="font-size: .68rem; letter-spacing: .08em;">
                                        Snel sorteren:
                                    </span>

                                    <a href="{{ request()->fullUrlWithQuery(['sortering' => 'naam', 'page' => null]) }}"
                                    class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'naam' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                    style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'naam' ? '.22' : '.10' }});">
                                        A–Z
                                    </a>

                                    <a href="{{ request()->fullUrlWithQuery(['sortering' => 'woorden', 'page' => null]) }}"
                                    class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'woorden' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                    style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'woorden' ? '.22' : '.10' }});">
                                        Populairste labels
                                    </a>

                                    <a href="{{ request()->fullUrlWithQuery(['sortering' => 'recent', 'page' => null]) }}"
                                    class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'recent' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                    style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'recent' ? '.22' : '.10' }});">
                                        Recent bijgewerkt
                                    </a>
                                </div>

                                @if ($hasActiveFilters)
                                    <a href="{{ url()->current() }}"
                                    class="small fw-semibold text-danger text-decoration-none d-inline-flex align-items-center gap-1">
                                        <x-heroicon-m-x-mark style="width: .9rem; height: .9rem;"/>
                                        <span>Filters wissen</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- ───── Labels Grid ───── --}}
    <div class="py-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">

                    <div class="row g-4">
                        @forelse($labels as $label)
                            <div class="col-12 col-md-6 col-xl-4 d-flex align-items-stretch">
                                <article class="card ink-card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden p-3 p-sm-4 w-100 d-flex flex-column"
                                         style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">

                                    <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                         width="112"
                                         height="76"
                                         viewBox="0 0 112 76"
                                         fill="none"
                                         preserveAspectRatio="none"
                                         style="transform-origin: top right;"
                                         aria-hidden="true">
                                        <path d="M30 0H112V65C98 70 86 55 67 55C48 55 29 59 24 43C19 27 30 14 30 0Z"
                                              fill="currentColor"
                                              class="text-dark"/>
                                    </svg>

                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3 position-relative">
                                        <span class="badge rounded-2 bg-success-subtle text-success-emphasis border border-success-subtle fw-semibold text-uppercase d-inline-flex align-items-center gap-1 px-2 py-1"
                                              style="font-size: .68rem; letter-spacing: .06em;">
                                            @if(($label->type ?? 'Algemeen') === 'Algemeen')
                                                <x-heroicon-m-tag class="me-1" style="width: .8rem; height: .8rem;" aria-hidden="true"/>
                                            @else
                                                <x-heroicon-m-squares-2x2 class="me-1" style="width: .8rem; height: .8rem;" aria-hidden="true"/>
                                            @endif
                                            <span>{{ $label->type ?? 'Algemeen' }}</span>
                                        </span>

                                        <span class="badge rounded-2 bg-body-tertiary text-body-emphasis shadow-sm border border-dark-subtle fw-semibold font-monospace px-2 py-1"
                                              style="font-size: .74rem; box-shadow: 1px 1px 0 rgba(var(--bs-dark-rgb), .10);">
                                            {{ $label->articles_count ?? 0 }}
                                            <span class="fw-normal text-body-secondary">items</span>
                                        </span>
                                    </div>

                                    <h2 class="h5 fw-bold color-green mb-2 position-relative">
                                        <a href="{{ route('label:show', $label) }}"
                                           class="stretched-link special-elite-regular text-decoration-none text-reset">
                                            {{ $label->name }}
                                        </a>
                                    </h2>

                                    <p class="small text-body-secondary label-excerpt-clamp mb-4 lh-base flex-grow-1 position-relative">
                                        @if($label->description)
                                            {{ $label->description }}
                                        @else
                                            <span class="fst-italic text-body-tertiary">
                                                Dit label bevat taalkundige metadata en gekoppelde fragmenten.
                                            </span>
                                        @endif
                                    </p>

                                    <div class="mt-auto pt-2 d-flex justify-content-between align-items-center small text-body-tertiary position-relative"
                                         style="border-top: 1px dashed var(--bs-border-color);">
                                        <span class="d-inline-flex align-items-center gap-1 font-monospace"
                                              style="font-size: .75rem;">
                                            <x-heroicon-o-clock style="width: .88rem; height: .88rem;" aria-hidden="true" class="me-1" />
                                            <span>{{ $label->updated_at->translatedFormat('d F Y') }}</span>
                                        </span>

                                        <a href="{{ route('label:show', $label) }}" class="small text-decoration-none fw-semibold text-body-emphasis d-inline-flex align-items-center gap-1"
                                              aria-hidden="true">
                                            <span>Openen</span>
                                            <span class="font-monospace">-&gt;</span>
                                    </a>
                                    </div>
                                </article>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden text-center py-5 px-4"
                                     style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">
                                    <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                         width="130"
                                         height="86"
                                         viewBox="0 0 130 86"
                                         fill="none"
                                         preserveAspectRatio="none"
                                         style="transform-origin: top right;"
                                         aria-hidden="true">
                                        <path d="M35 0H130V73C113 78 100 62 78 62C56 62 34 66 29 48C24 30 35 16 35 0Z"
                                              fill="currentColor"
                                              class="text-dark"/>
                                    </svg>

                                    <div class="card-body position-relative">
                                        <div class="rounded-3 bg-body-tertiary border border-dark-subtle text-body-emphasis d-inline-flex align-items-center justify-content-center mb-3"
                                             style="width: 3.5rem; height: 3.5rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);"
                                             aria-hidden="true">
                                            <x-heroicon-o-tag style="width: 1.5rem; height: 1.5rem;"/>
                                        </div>

                                        <h3 class="h5 fw-bold text-body-emphasis mb-1">Geen labels gevonden</h3>
                                        <p class="small text-body-secondary mb-0">
                                            Pas je zoekopdracht of sortering aan om resultaten te bekijken.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-5">
                        {{ $labels->onEachSide(1)->appends(request()->query())->links('components.pagination.brutalist-ink') }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
