@extends('layouts.application-blank', ['title' => 'Regio informatie'])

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

        .ink-card .ink-arrow {
            opacity: 0;
            transform: translateX(-4px);
            transition: opacity .15s ease, transform .15s ease;
        }

        .ink-card:hover .ink-arrow,
        .ink-card:focus-within .ink-arrow {
            opacity: 1;
            transform: none;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .leaflet-tile {
            border-color: transparent;
        }

        .leaflet-container path.leaflet-interactive:focus:not(:focus-visible) {
            outline: 0;
        }
    </style>
@endonce

@php
    $view = in_array(request('weergave'), ['lijst', 'kaarten'], true) ? request('weergave') : 'lijst';
    $activeSort = request('sortering', '');
    $activeLetter = strtoupper((string) request('letter', ''));
    $hasActiveFilters = filled(request('zoekterm')) || filled($activeSort) || preg_match('/^[A-Z]$/', $activeLetter) === 1;
    $randomArticle = $relatedArticles->isNotEmpty() ? $relatedArticles->getCollection()->random() : null;
    $perPageOptions = $perPageOptions ?? [12, 24, 48];
    $currentPerPage = (int) request('per_pagina', $perPageOptions[0]);
@endphp

@section('jumbotron')
    <header class="border-bottom position-relative ink-host"
            style="background: linear-gradient(180deg, rgba(var(--bs-success-rgb), .08) 0%, rgba(var(--bs-body-bg-rgb), 1) 100%);">

        {{-- Grote achtergrond-inktvlek rechtsboven --}}
        <svg class="position-absolute top-0 end-0 ink-blob pe-none"
             width="250"
             height="160"
             viewBox="0 0 250 160"
             fill="none"
             preserveAspectRatio="none"
             style="transform-origin: top right;"
             aria-hidden="true">
            <path d="M70 0H250V134C219 144 194 111 150 111C106 111 63 119 52 86C41 53 70 27 70 0Z"
                  fill="currentColor"
                  class="text-dark"/>
        </svg>

        <div class="container-fluid py-5 position-relative">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="row g-4 align-items-stretch flex-column-reverse flex-lg-row">

                        {{-- Linkerkolom: Breadcrumb, titel, badges, actieknoppen en metadata --}}
                        <div class="col-lg-7 d-flex flex-column justify-content-between">
                            <div>
                                <nav aria-label="breadcrumb" class="mb-3">
                                    <ol class="breadcrumb small mb-0">
                                        <li class="breadcrumb-item">
                                            <a href="{{ url('/') }}"
                                               class="text-decoration-none text-body-secondary d-inline-flex align-items-center gap-1">
                                                <x-heroicon-o-home style="width: .85rem; height: .85rem;"/>
                                                <span>{{ config('app.name', 'Laravel') }}</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active text-body-emphasis fw-medium" aria-current="page">
                                            Regio: {{ $region->name }}
                                        </li>
                                    </ol>
                                </nav>

                                <div class="d-flex align-items-start gap-3 gap-sm-4 mb-3">
                                    <div class="rounded-3 bg-danger-subtle text-danger-emphasis d-none d-sm-inline-flex align-items-center justify-content-center flex-shrink-0 border border-danger-subtle"
                                         style="width: 3.75rem; height: 3.75rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);"
                                         aria-hidden="true">
                                        <x-heroicon-o-map-pin style="width: 1.65rem; height: 1.65rem;"/>
                                    </div>

                                    <div class="min-w-0">
                                        <div class="text-uppercase fw-semibold special-elite-regular text-danger mb-1"
                                             style="font-size: .7rem; letter-spacing: .1em;">
                                            Taalkundige regio
                                        </div>

                                        <h1 class="display-5 special-elite-regular fw-bold text-body-emphasis mb-2 lh-1.1">
                                            {{ $region->name }}
                                        </h1>

                                        @if (!empty($region->description))
                                            <p class="fs-6 text-body-secondary mb-0 lh-base">
                                                {{ $region->description }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Kernbadges --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                                    <span class="badge rounded-2 bg-body text-body-emphasis border border-dark-subtle fw-semibold font-monospace px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5"
                                          style="font-size: .78rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
                                        <x-heroicon-o-book-open class="text-success me-1" style="width: .9rem; height: .9rem;"/>
                                        <span>{{ $relatedArticles->total() }}</span>
                                        <span class="ms-2 fw-normal text-body-secondary">woorden</span>
                                    </span>

                                    @if ($popularWord)
                                        <a href="{{ route('word-information.show', $popularWord) }}"
                                           class="badge rounded-2 bg-danger-subtle text-danger-emphasis border border-danger-subtle text-decoration-none fw-semibold px-2.5 py-1.5 d-inline-flex align-items-center gap-1.5"
                                           style="font-size: .78rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
                                            <x-heroicon-m-fire class="me-1" style="width: .9rem; height: .9rem;"/>
                                            <span class="fw-normal">Trending:</span>
                                            <strong class="ms-2">{{ $popularWord->word }}</strong>
                                        </a>
                                    @endif
                                </div>

                                {{-- Actieknoppen in de hero --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
                                    @if ($randomArticle)
                                        <a href="{{ route('word-information.show', $randomArticle) }}"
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
                                            <x-heroicon-o-light-bulb class="position-relative me-2" style="width: .95rem; height: .95rem;"/>
                                            <span class="position-relative">Verras me met een woord</span>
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
                                        <x-heroicon-m-plus class="position-relative text-body-secondary me-2" style="width: .95rem; height: .95rem;"/>
                                        <span class="position-relative">Woord toevoegen</span>
                                    </a>

                                    <button type="button"
                                            id="copyRegionLinkBtn"
                                            data-url="{{ url()->current() }}"
                                            class="btn btn-body btn-sm rounded-3 border border-dark-subtle px-3 py-2 fw-medium text-body-secondary d-inline-flex align-items-center gap-1.5"
                                            style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);">
                                        <x-heroicon-o-link style="width: .9rem; height: .9rem;" class="me-2"/>
                                        <span id="copyRegionLinkLabel">Link kopiëren</span>
                                    </button>
                                </div>
                            </div>

                            <div class="pt-3 small text-body-tertiary d-flex flex-wrap gap-3"
                                 style="border-top: 1px dashed var(--bs-border-color);">
                                <span class="d-inline-flex align-items-center gap-1 font-monospace"
                                      style="font-size: .76rem;">
                                    <x-heroicon-o-calendar-days style="width: .88rem; height: .88rem;" class="me-1" aria-hidden="true"/>
                                    <span>{{ $region->created_at->translatedFormat('d F Y') }}</span>
                                </span>

                                <span class="vr"></span>

                                <span class="d-inline-flex align-items-center gap-1 font-monospace"
                                      style="font-size: .76rem;">
                                    <x-heroicon-o-arrow-path class="me-1" style="width: .88rem; height: .88rem;" aria-hidden="true"/>
                                    <span>Laatste update: {{ $region->updated_at->translatedFormat('d F Y') }}</span>
                                </span>
                            </div>
                        </div>

                        {{-- Rechterkolom: Interactief kaartpaneel --}}
                        <div class="col-lg-5 d-flex">
                            <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden w-100"
                                 style="min-height: 260px; box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">
                                <div id="map" class="h-100 w-100" style="min-height: 260px;"></div>

                                <div class="position-absolute top-0 end-0 m-2 d-flex align-items-center gap-1.5" style="z-index: 1000;">
                                    <button type="button"
                                            id="resetMapBoundsBtn"
                                            class="btn btn-sm rounded-2 bg-body text-body-emphasis border border-dark-subtle px-2 py-1 d-inline-flex align-items-center gap-1 fw-semibold"
                                            style="font-size: .72rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .16);"
                                            title="Regio centreren op de kaart">
                                        <x-heroicon-m-viewfinder-circle class="text-success" style="width: .85rem; height: .85rem;"/>
                                        <span>Centreren</span>
                                    </button>
                                </div>

                                <div class="position-absolute bottom-0 start-0 m-2" style="z-index: 1000;">
                                    <span class="badge rounded-2 bg-body text-body-emphasis border border-dark-subtle px-2 py-1 fw-medium d-inline-flex align-items-center gap-1"
                                          style="font-size: .72rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                                        <x-heroicon-m-map-pin class="text-danger" style="width: .8rem; height: .8rem;"/>
                                        <span>{{ $region->name }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- A–Z Indexbalk (ondersteunt zowel ?letter=A met aantallen als fallback naar ?zoekterm=A) --}}
    <div class="bg-body border-bottom">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 py-2 d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3">
                    <span class="text-uppercase fw-semibold text-body-tertiary flex-shrink-0"
                          style="font-size: .68rem; letter-spacing: .1em;">
                        Index:
                    </span>

                    <div class="d-flex flex-wrap align-items-center gap-1">
                        @if (isset($letters))
                            <a href="{{ request()->fullUrlWithoutQuery(['letter', 'page']) }}#woorden"
                               class="badge rounded-2 text-decoration-none fw-semibold font-monospace px-2 py-1 border {{ $activeLetter === '' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                               style="font-size: .75rem; box-shadow: 1px 1px 0 rgba(var(--bs-dark-rgb), {{ $activeLetter === '' ? '.22' : '.10' }});">
                                Alles
                            </a>
                        @endif

                        @foreach (range('A', 'Z') as $character)
                            @if (isset($letters))
                                @php
                                    $letterCount = (int) ($letters[$character] ?? 0);
                                    $isActiveLetter = $activeLetter === $character;
                                @endphp

                                @if ($letterCount > 0 || $isActiveLetter)
                                    <a href="{{ request()->fullUrlWithQuery(['letter' => $character, 'page' => null]) }}#woorden"
                                       title="{{ $letterCount }} {{ $letterCount === 1 ? 'woord' : 'woorden' }}"
                                       class="badge rounded-2 text-decoration-none fw-semibold font-monospace px-2 py-1 border {{ $isActiveLetter ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                       style="font-size: .75rem; box-shadow: 1px 1px 0 rgba(var(--bs-dark-rgb), {{ $isActiveLetter ? '.22' : '.10' }});">
                                        {{ $character }}
                                    </a>
                                @else
                                    <span class="badge rounded-2 bg-body text-body-tertiary border border-light-subtle fw-normal font-monospace px-2 py-1 opacity-50"
                                          style="font-size: .75rem;">
                                        {{ $character }}
                                    </span>
                                @endif
                            @else
                                @php $isActiveChar = strtoupper((string) request('zoekterm')) === $character; @endphp

                                <a href="{{ route('region:show', ['region' => $region, 'zoekterm' => $character]) }}#woorden"
                                   class="badge rounded-2 text-decoration-none fw-semibold font-monospace px-2 py-1 border {{ $isActiveChar ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                   style="font-size: .75rem; box-shadow: 1px 1px 0 rgba(var(--bs-dark-rgb), {{ $isActiveChar ? '.22' : '.10' }});">
                                    {{ $character }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="py-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="row g-4 g-lg-5 align-items-start">

                        {{-- Linker hoofdinhoud: Zoekbalk, toolbar & woorden --}}
                        <div class="col-lg-8 col-xl-9">

                            {{-- Zoek- & sorteerkaart --}}
                            <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden mb-4"
                                 style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">

                                <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                     width="130"
                                     height="82"
                                     viewBox="0 0 130 82"
                                     fill="none"
                                     preserveAspectRatio="none"
                                     style="transform-origin: top right;"
                                     aria-hidden="true">
                                    <path d="M35 0H130V70C113 75 100 59 78 59C56 59 34 63 29 46C24 29 35 15 35 0Z"
                                          fill="currentColor"
                                          class="text-dark"/>
                                </svg>

                                <div class="card-body p-3 p-sm-4 position-relative">
                                    <form action="#woorden" method="GET" class="row g-2 g-md-3 align-items-center">
                                        @if (request()->filled('weergave'))
                                            <input type="hidden" name="weergave" value="{{ $view }}">
                                        @endif
                                        @if (request()->filled('per_pagina'))
                                            <input type="hidden" name="per_pagina" value="{{ $currentPerPage }}">
                                        @endif
                                        @if (preg_match('/^[A-Z]$/', $activeLetter) === 1)
                                            <input type="hidden" name="letter" value="{{ $activeLetter }}">
                                        @endif

                                        <div class="col-12 col-md-6 col-lg-7">
                                            <label for="regionSearchInput" class="visually-hidden">
                                                Zoek in {{ $region->name }}
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text rounded-start-3 border-dark-subtle bg-body-tertiary text-body-secondary">
                                                    <x-heroicon-o-magnifying-glass style="width: 1rem; height: 1rem;"/>
                                                </span>
                                                <input type="text"
                                                       id="regionSearchInput"
                                                       name="zoekterm"
                                                       value="{{ request('zoekterm') }}"
                                                       class="form-control rounded-end-3 border-dark-subtle bg-body"
                                                       placeholder="Zoek op woord of betekenis in {{ $region->name }}..."
                                                       autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="col-12 col-sm-7 col-md-4 col-lg-3">
                                            <label for="regionSortSelect" class="visually-hidden">Sortering</label>
                                            <select id="regionSortSelect"
                                                    name="sortering"
                                                    class="form-select rounded-3 border-dark-subtle bg-body"
                                                    onchange="this.form.submit()">
                                                <option value="" @selected($activeSort === '')>Standaard sortering</option>
                                                <option value="alfabetisch" @selected($activeSort === 'alfabetisch')>Alfabetisch (A–Z)</option>
                                                <option value="populariteit" @selected($activeSort === 'populariteit')>Meest bekeken</option>
                                                <option value="recent" @selected($activeSort === 'recent')>Recent toegevoegd</option>
                                            </select>
                                        </div>

                                        <div class="col-12 col-sm-5 col-md-2">
                                            <button type="submit"
                                                    class="btn btn-success rounded-3 border border-dark w-100 py-2 fw-semibold d-inline-flex align-items-center justify-content-center gap-1.5 position-relative overflow-hidden"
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
                                                <span class="position-relative">Zoeken</span>
                                            </button>
                                        </div>
                                    </form>

                                    {{-- Snel-sorteerchips --}}
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 mt-3 border-top"
                                         style="border-top-style: dashed !important;">
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="text-uppercase fw-semibold text-body-tertiary me-1"
                                                  style="font-size: .68rem; letter-spacing: .08em;">
                                                Snel sorteren:
                                            </span>

                                            <a href="{{ request()->fullUrlWithQuery(['sortering' => 'alfabetisch', 'page' => null]) }}#woorden"
                                               class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'alfabetisch' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                               style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'alfabetisch' ? '.22' : '.10' }});">
                                                A–Z
                                            </a>

                                            <a href="{{ request()->fullUrlWithQuery(['sortering' => 'populariteit', 'page' => null]) }}#woorden"
                                               class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'populariteit' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                               style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'populariteit' ? '.22' : '.10' }});">
                                                Meest bekeken
                                            </a>

                                            <a href="{{ request()->fullUrlWithQuery(['sortering' => 'recent', 'page' => null]) }}#woorden"
                                               class="badge rounded-2 text-decoration-none fw-semibold px-2.5 py-1.5 border {{ $activeSort === 'recent' ? 'bg-success text-white border-dark' : 'bg-body-tertiary text-body-emphasis border-dark-subtle' }}"
                                               style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), {{ $activeSort === 'recent' ? '.22' : '.10' }});">
                                                Recent toegevoegd
                                            </a>
                                        </div>

                                        @if ($hasActiveFilters)
                                            <a href="{{ url()->current() }}#woorden"
                                               class="small fw-semibold text-danger text-decoration-none d-inline-flex align-items-center gap-1">
                                                <x-heroicon-m-x-mark style="width: .9rem; height: .9rem;"/>
                                                <span>Wis alles</span>
                                            </a>
                                        @endif
                                    </div>

                                    {{-- Actieve filterpills --}}
                                    @if ($hasActiveFilters)
                                        <div class="d-flex align-items-center flex-wrap gap-2 mt-2 pt-2 border-top"
                                             style="border-top-style: dashed !important;">
                                            <span class="text-uppercase fw-semibold text-body-tertiary me-1"
                                                  style="font-size: .68rem; letter-spacing: .08em;">
                                                Actief:
                                            </span>

                                            @if (preg_match('/^[A-Z]$/', $activeLetter) === 1)
                                                <span class="badge rounded-2 bg-success-subtle text-success-emphasis border border-success-subtle fw-semibold px-2.5 py-1 d-inline-flex align-items-center gap-1.5"
                                                      style="font-size: .74rem;">
                                                    <span>Letter: {{ $activeLetter }}</span>
                                                    <a href="{{ request()->fullUrlWithoutQuery(['letter', 'page']) }}#woorden"
                                                       class="text-success-emphasis text-decoration-none d-inline-flex align-items-center"
                                                       aria-label="Letterfilter wissen">
                                                        <x-heroicon-m-x-mark class="ms-1" style="width: .85rem; height: .85rem;"/>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request()->filled('zoekterm'))
                                                <span class="badge rounded-2 bg-body-tertiary text-body-emphasis border border-dark-subtle fw-semibold px-2.5 py-1 d-inline-flex align-items-center gap-1.5"
                                                      style="font-size: .74rem;">
                                                    <span>“{{ request('zoekterm') }}”</span>
                                                    <a href="{{ request()->fullUrlWithoutQuery(['zoekterm', 'page']) }}#woorden"
                                                       class="text-body-secondary text-decoration-none d-inline-flex align-items-center"
                                                       aria-label="Zoekterm wissen">
                                                        <x-heroicon-m-x-mark class="ms-1" style="width: .85rem; height: .85rem;"/>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (filled($activeSort))
                                                <span class="badge rounded-2 bg-body-tertiary text-body-emphasis border border-dark-subtle fw-semibold px-2.5 py-1 d-inline-flex align-items-center gap-1.5"
                                                      style="font-size: .74rem;">
                                                    <x-heroicon-m-arrows-up-down class="me-2" style="width: .8rem; height: .8rem;"/>
                                                    <span>{{ ucfirst($activeSort) }}</span>
                                                    <a href="{{ request()->fullUrlWithoutQuery(['sortering', 'page']) }}#woorden"
                                                       class="text-body-secondary text-decoration-none d-inline-flex align-items-center"
                                                       aria-label="Sortering wissen">
                                                        <x-heroicon-m-x-mark class="ms-1" style="width: .85rem; height: .85rem;"/>
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <hr style="border-style: dashed;">

                            {{-- Toolbar boven de resultaten: titel + per pagina + weergave-toggle --}}
                            <div id="woorden" class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
                                <div>
                                    <div class="text-uppercase fw-semibold text-body-tertiary mb-1"
                                        style="font-size: .68rem; letter-spacing: .1em;">
                                        Woordenboek
                                    </div>
                                    <h2 class="h4 fw-bold text-body-emphasis mb-0 d-inline-flex align-items-center gap-2 lh-1">
                                        <span>Gekoppelde woorden</span>
                                        <span class="badge rounded-2 bg-body-tertiary text-body-emphasis border border-dark-subtle font-monospace fw-semibold"
                                            style="font-size: .78rem;">
                                            {{ $relatedArticles->total() }}
                                        </span>
                                    </h2>
                                </div>

                                <div class="d-flex align-items-center gap-2 ms-auto">
                                    {{-- Items per pagina (optioneel als controller dit ondersteunt) --}}
                                    @if (isset($perPageOptions))
                                        <form method="GET" action="#woorden" class="d-none d-sm-inline-flex align-items-center gap-2 mb-0">
                                            @foreach (request()->except(['per_pagina', 'page']) as $key => $val)
                                                @if (is_scalar($val))
                                                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                                @endif
                                            @endforeach
                                            <label for="regionPerPage"
                                                class="small text-body-tertiary text-uppercase fw-semibold mb-0 lh-1"
                                                style="font-size: .66rem; letter-spacing: .08em;">
                                                Toon:
                                            </label>
                                            <select id="regionPerPage"
                                                    name="per_pagina"
                                                    onchange="this.form.submit()"
                                                    class="form-select form-select-sm rounded-3 border-dark-subtle bg-body font-monospace py-1.5"
                                                    style="width: auto; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);">
                                                @foreach ($perPageOptions as $option)
                                                    <option value="{{ $option }}" @selected($currentPerPage === $option)>{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif

                                    <span class="vr"></span>

                                    {{-- Gesegmenteerde weergave-toggle --}}
                                    <div>
                                        <a href="{{ request()->fullUrlWithQuery(['weergave' => 'lijst', 'page' => null]) }}#woorden"
                                        aria-label="Lijstweergave"
                                        aria-pressed="{{ $view === 'lijst' ? 'true' : 'false' }}"
                                        class="btn btn-sm rounded-2 px-2 py-1 d-inline-flex align-items-center justify-content-center lh-1 position-relative overflow-hidden {{ $view === 'lijst' ? 'btn-success border border-dark text-white' : 'btn-link link-secondary text-decoration-none border border-transparent' }}">
                                            @if ($view === 'lijst')
                                                <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                                    width="24"
                                                    height="20"
                                                    viewBox="0 0 24 20"
                                                    fill="none"
                                                    preserveAspectRatio="none"
                                                    style="transform-origin: top right;"
                                                    aria-hidden="true">
                                                    <path d="M8 0H24V16C20 18 17 13 12 13C7 13 4 14 3 10C2 6 8 4 8 0Z"
                                                        fill="currentColor"
                                                        class="text-dark"/>
                                                </svg>
                                            @endif
                                            <x-heroicon-m-list-bullet class="position-relative" style="width: 1rem; height: 1rem;"/>
                                        </a>

                                        <a href="{{ request()->fullUrlWithQuery(['weergave' => 'kaarten', 'page' => null]) }}#woorden"
                                        aria-label="Kaartweergave"
                                        aria-pressed="{{ $view === 'kaarten' ? 'true' : 'false' }}"
                                        class="btn btn-sm rounded-2 px-2 py-1 d-inline-flex align-items-center justify-content-center lh-1 position-relative overflow-hidden {{ $view === 'kaarten' ? 'btn-success border border-dark text-white' : 'btn-link link-secondary text-decoration-none border border-transparent' }}">
                                            @if ($view === 'kaarten')
                                                <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                                    width="24"
                                                    height="20"
                                                    viewBox="0 0 24 20"
                                                    fill="none"
                                                    preserveAspectRatio="none"
                                                    style="transform-origin: top right;"
                                                    aria-hidden="true">
                                                    <path d="M8 0H24V16C20 18 17 13 12 13C7 13 4 14 3 10C2 6 8 4 8 0Z"
                                                        fill="currentColor"
                                                        class="text-dark"/>
                                                </svg>
                                            @endif
                                            <x-heroicon-m-squares-2x2 class="position-relative" style="width: 1rem; height: 1rem;"/>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <hr style="border-style: dashed;">

                            {{-- Woorden sectie --}}
                            <section>
                                @if ($relatedArticles->total() > 0)
                                    @if ($view === 'kaarten')
                                        {{-- Kaartweergave --}}
                                        <div class="row g-3 mb-4">
                                            @foreach ($relatedArticles as $relatedArticle)
                                                <div class="col-12 col-md-6">
                                                    <article class="card ink-card rounded-4 border border-dark-subtle bg-body h-100 position-relative overflow-hidden p-3 p-sm-4 d-flex flex-column"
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

                                                        <div class="d-flex align-items-center gap-3 mb-2 position-relative">
                                                            <span class="rounded-3 border border-dark-subtle bg-body-tertiary text-body-emphasis fw-bold font-monospace d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                                  style="width: 2.5rem; height: 2.5rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);"
                                                                  aria-hidden="true">
                                                                {{ mb_strtoupper(mb_substr($relatedArticle->word, 0, 1)) }}
                                                            </span>

                                                            <h3 class="h5 fw-bold color-green mb-0 text-truncate">
                                                                <a href="{{ route('word-information.show', $relatedArticle) }}"
                                                                   class="stretched-link text-decoration-none text-reset">
                                                                    {{ $relatedArticle->word }}
                                                                </a>
                                                            </h3>
                                                        </div>

                                                        <p class="small text-body-secondary line-clamp-3 mb-3 lh-base flex-grow-1 position-relative">
                                                            {{ $relatedArticle->seo_description ?: str($relatedArticle->description ?? '')->words(24)->stripTags() }}
                                                        </p>

                                                        <div class="mt-auto pt-2 d-flex align-items-center justify-content-between small text-body-secondary position-relative"
                                                             style="border-top: 1px dashed var(--bs-border-color);">
                                                            <span class="d-inline-flex align-items-center gap-1 font-monospace"
                                                                  style="font-size: .76rem;">
                                                                <x-heroicon-o-eye class="text-success me-1" style="width: .9rem; height: .9rem;" aria-hidden="true"/>
                                                                <span>{{ toHumanReadableNumber((int) $relatedArticle->views) }}</span>
                                                            </span>

                                                            <span class="small fw-semibold text-body-emphasis d-inline-flex align-items-center gap-1"
                                                                  aria-hidden="true">
                                                                <span>Bekijken</span>
                                                                <span class="font-monospace">-&gt;</span>
                                                            </span>
                                                        </div>
                                                    </article>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        {{-- Lijstweergave --}}
                                        <div class="d-flex flex-column gap-3 mb-4">
                                            @foreach ($relatedArticles as $relatedArticle)
                                                <article class="card ink-card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden p-3 p-sm-4"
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

                                                    <div class="d-flex gap-3 position-relative">
                                                        <div class="rounded-3 border border-dark-subtle bg-body-tertiary text-body-emphasis fw-bold font-monospace d-none d-sm-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                             style="width: 2.75rem; height: 2.75rem; font-size: 1.05rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .10);"
                                                             aria-hidden="true">
                                                            {{ mb_strtoupper(mb_substr($relatedArticle->word, 0, 1)) }}
                                                        </div>

                                                        <div class="row align-items-center g-3 flex-grow-1 min-w-0">
                                                            <div class="col-md-4">
                                                                <div class="d-flex align-items-center gap-1.5 mb-1">
                                                                    <h3 class="h5 fw-bold color-green mb-0 text-truncate">
                                                                        <a href="{{ route('word-information.show', $relatedArticle) }}"
                                                                           class="stretched-link text-decoration-none text-reset">
                                                                            {{ $relatedArticle->word }}
                                                                        </a>
                                                                    </h3>
                                                                    <x-heroicon-m-arrow-right class="ink-arrow color-green flex-shrink-0"
                                                                                              style="width: .95rem; height: .95rem;"
                                                                                              aria-hidden="true"/>
                                                                </div>

                                                                <span class="d-inline-flex align-items-center gap-1 small text-body-secondary font-monospace"
                                                                      style="font-size: .76rem;">
                                                                    <x-heroicon-o-eye class="text-success" style="width: .88rem; height: .88rem;" aria-hidden="true"/>
                                                                    <span>{{ toHumanReadableNumber((int) $relatedArticle->views) }} weergaves</span>
                                                                </span>
                                                            </div>

                                                            <div class="col-md-5">
                                                                <p class="small text-body-secondary mb-0 line-clamp-2 lh-base">
                                                                    {{ $relatedArticle->seo_description ?: str($relatedArticle->description ?? '')->words(24)->stripTags() }}
                                                                </p>
                                                            </div>

                                                            <div class="col-md-3 text-md-end">
                                                                <span class="small fw-semibold text-body-emphasis d-inline-flex align-items-center gap-1"
                                                                      aria-hidden="true">
                                                                    <span>Bekijken</span>
                                                                    <span class="font-monospace">-&gt;</span>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </article>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Paginatie --}}
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3"
                                         style="border-top: 1px dashed var(--bs-border-color);">
                                        <span class="small text-body-secondary font-monospace" style="font-size: .78rem;">
                                            Resultaten {{ $relatedArticles->firstItem() }} – {{ $relatedArticles->lastItem() }} van {{ $relatedArticles->total() }}
                                        </span>
                                        <div>
                                            {{ $relatedArticles->onEachSide(1)->appends(request()->query())->links() }}
                                        </div>
                                    </div>
                                @else
                                    {{-- Empty state --}}
                                    <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden text-center py-5 px-4"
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

                                        <div class="card-body position-relative">
                                            <div class="rounded-3 bg-body-tertiary border border-dark-subtle text-body-emphasis d-inline-flex align-items-center justify-content-center mb-3"
                                                 style="width: 3.5rem; height: 3.5rem; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);"
                                                 aria-hidden="true">
                                                <x-heroicon-o-magnifying-glass style="width: 1.5rem; height: 1.5rem;"/>
                                            </div>

                                            <h3 class="h5 fw-bold text-body-emphasis mb-1">Geen woorden gevonden</h3>
                                            <p class="small text-body-secondary mx-auto mb-3" style="max-width: 24rem;">
                                                We konden geen woorden vinden die matchen met je zoekopdracht binnen {{ $region->name }}.
                                            </p>

                                            <div class="d-flex flex-wrap justify-content-center gap-2">
                                                @if ($hasActiveFilters)
                                                    <a href="{{ url()->current() }}#woorden"
                                                       class="btn btn-success btn-sm rounded-3 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5"
                                                       style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                                                        <x-heroicon-m-arrow-path style="width: .9rem; height: .9rem;"/>
                                                        <span>Filters wissen</span>
                                                    </a>
                                                @endif

                                                <a href="{{ route('definitions.create') }}"
                                                   class="btn btn-body btn-sm rounded-3 border border-dark-subtle px-3 py-2 fw-medium text-body-emphasis d-inline-flex align-items-center gap-1.5"
                                                   style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .12);">
                                                    <x-heroicon-m-plus style="width: .9rem; height: .9rem;"/>
                                                    <span>Woord toevoegen</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </section>
                        </div>

                        {{-- Zijbalk: Statistieken, gerelateerde regio's & bijdragekaart --}}
                        <div class="col-lg-4 col-xl-3">
                            <aside class="d-flex flex-column gap-4">

                                {{-- Statistiekenkaart --}}
                                <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden p-4"
                                     style="box-shadow: 3px 3px 0 rgba(var(--bs-dark-rgb), .14);">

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

                                    <div class="position-relative">
                                        <div class="text-uppercase fw-semibold text-success mb-1"
                                             style="font-size: .68rem; letter-spacing: .1em;">
                                            Regio analyse
                                        </div>
                                        <h2 class="h6 fw-bold text-body-emphasis mb-4">Statistieken</h2>

                                        <div class="d-flex flex-column gap-3">
                                            <div class="d-flex align-items-center gap-3 pb-3 border-bottom"
                                                 style="border-bottom-style: dashed !important;">
                                                <div class="rounded-3 shadow-sm bg-body-tertiary border border-dark-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                     style="width: 2.25rem; height: 2.25rem;">
                                                    <x-heroicon-o-eye class="text-success" style="width: 1rem; height: 1rem;"/>
                                                </div>
                                                <div>
                                                    <div class="h5 fw-bold font-monospace text-body-emphasis mb-0 lh-1">
                                                        {{ $analytics['views']['statistic'] }}
                                                    </div>
                                                    <div class="text-uppercase fw-semibold text-body-tertiary mt-1"
                                                         style="font-size: .65rem; letter-spacing: .08em;">
                                                        Totale interactie
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center gap-3 pb-3 border-bottom"
                                                 style="border-bottom-style: dashed !important;">
                                                <div class="rounded-3 shadow-sm bg-body-tertiary border border-dark-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                     style="width: 2.25rem; height: 2.25rem;">
                                                    <x-heroicon-o-language class="text-success" style="width: 1rem; height: 1rem;"/>
                                                </div>
                                                <div>
                                                    <div class="h5 fw-bold font-monospace text-body-emphasis mb-0 lh-1">
                                                        {{ $analytics['word']['statistic'] }}
                                                    </div>
                                                    <div class="text-uppercase fw-semibold text-body-tertiary mt-1"
                                                         style="font-size: .65rem; letter-spacing: .08em;">
                                                        Geregistreerde termen
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-3 shadow-sm bg-body-tertiary border border-dark-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                                     style="width: 2.25rem; height: 2.25rem;">
                                                    <x-heroicon-o-user-group class="text-success" style="width: 1rem; height: 1rem;"/>
                                                </div>
                                                <div>
                                                    <div class="h5 fw-bold font-monospace text-body-emphasis mb-0 lh-1">
                                                        {{ $analytics['contributor']['statistic'] }}
                                                    </div>
                                                    <div class="text-uppercase fw-semibold text-body-tertiary mt-1"
                                                         style="font-size: .65rem; letter-spacing: .08em;">
                                                        Unieke bijdragers
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Optioneel: Andere regio's (wanneer $relatedRegions wordt meegegeven) --}}
                                @if (!empty($relatedRegions) && $relatedRegions->isNotEmpty())
                                    <div class="card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden p-4"
                                         style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                                        <div class="text-uppercase fw-semibold text-body-tertiary mb-1"
                                             style="font-size: .68rem; letter-spacing: .1em;">
                                            Verken verder
                                        </div>
                                        <h3 class="h6 fw-bold text-body-emphasis mb-3">Andere regio’s</h3>

                                        <div class="d-flex flex-wrap gap-1.5">
                                            @foreach ($relatedRegions as $otherRegion)
                                                <a href="{{ route('region:show', $otherRegion) }}"
                                                   class="badge rounded-2 bg-body-tertiary text-body-emphasis border border-dark-subtle text-decoration-none fw-semibold px-2.5 py-1.5 d-inline-flex align-items-center gap-1"
                                                   style="font-size: .74rem; box-shadow: 1px 1px 0 rgba(var(--bs-dark-rgb), .10);">
                                                    <x-heroicon-m-map-pin class="text-success" style="width: .78rem; height: .78rem;"/>
                                                    <span>{{ $otherRegion->name }}</span>
                                                    @if (isset($otherRegion->articles_count))
                                                        <span class="font-monospace text-body-tertiary fw-normal">({{ $otherRegion->articles_count }})</span>
                                                    @endif
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                {{-- Call-out kaart: Draag bij --}}
                                <div class="card ink-card rounded-4 border border-dark-subtle bg-body position-relative overflow-hidden p-4"
                                     style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                                    <svg class="position-absolute top-0 end-0 ink-blob pe-none"
                                         width="96"
                                         height="64"
                                         viewBox="0 0 96 64"
                                         fill="none"
                                         preserveAspectRatio="none"
                                         style="transform-origin: top right;"
                                         aria-hidden="true">
                                        <path d="M26 0H96V54C84 58 74 46 58 46C42 46 24 49 20 36C16 23 26 12 26 0Z"
                                              fill="currentColor"
                                              class="text-dark"/>
                                    </svg>

                                    <div class="position-relative">
                                        <h3 class="h6 fw-bold text-body-emphasis mb-2">
                                            Draag bij aan {{ config('app.name', 'Laravel') }}
                                        </h3>
                                        <p class="small text-body-secondary lh-base mb-3">
                                            De taal van <strong class="text-body-emphasis">{{ $region->name }}</strong> leeft dankzij jou. Heb je een suggestie voor een ontbrekende term?
                                        </p>
                                        <a href="{{ route('definitions.create') }}"
                                           class="btn btn-success btn-sm rounded-3 border border-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1.5"
                                           style="box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                                            <x-heroicon-m-plus style="width: .9rem; height: .9rem;" class="me-2"/>
                                            <span>Suggestie inzenden</span>
                                        </a>
                                    </div>
                                </div>

                            </aside>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <link rel="stylesheet"
          href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
          crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""></script>

    <script>
        const map = L.map('map', {
            zoomControl: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            touchZoom: false,
            boxZoom: false,
            keyboard: false,
            dragging: false
        }).setView([50.8503, 4.3517], 7);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        let regionBounds = null;
        const geoApiUrl = '/api/geo-data/{{ $region->id }}';

        fetch(geoApiUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(geojsonData => {
                if (geojsonData && geojsonData.type === 'FeatureCollection') {
                    const getColor = () => '#198754';

                    const geojsonLayer = L.geoJSON(geojsonData, {
                        style: feature => ({
                            color: getColor(feature.properties.region_id),
                            weight: 1.5,
                            opacity: 1,
                            fillColor: getColor(feature.properties.region_id),
                            fillOpacity: 0.14
                        }),
                        onEachFeature: (feature, layer) => {
                            layer.bindPopup(
                                '<strong>Gemeente(s):</strong><br>' + feature.properties.name +
                                '<br><br><strong>Taalkundige regio:</strong><br>' + feature.properties.region_name
                            );
                        }
                    }).addTo(map);

                    regionBounds = geojsonLayer.getBounds();
                    map.fitBounds(regionBounds);
                } else {
                    console.error('Invalid GeoJSON data received:', geojsonData);
                }
            })
            .catch(error => {
                console.error('Error fetching geo data:', error);
            });

        document.getElementById('resetMapBoundsBtn')?.addEventListener('click', () => {
            if (regionBounds) {
                map.fitBounds(regionBounds);
            }
        });

        document.getElementById('copyRegionLinkBtn')?.addEventListener('click', async function () {
            const url = this.dataset.url;
            const label = document.getElementById('copyRegionLinkLabel');

            try {
                await navigator.clipboard.writeText(url);
                if (label) {
                    const original = label.textContent;
                    label.textContent = 'Gekopieerd!';
                    setTimeout(() => { label.textContent = original; }, 2000);
                }
            } catch (e) {
                console.error('Kopiëren mislukt:', e);
            }
        });
    </script>
@endsection
