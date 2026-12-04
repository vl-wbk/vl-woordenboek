@extends('layouts.application-blank', ['title' => $word->word])

@php
    $hasRelated = $word->related->isNotEmpty();
    $hasSources = $word->sources?->isNotEmpty() ?? false;
@endphp

@section('openGraph')
    <meta property="og:title" content="{{ $word->word }} - {{ config('app.name', 'Laravel') }}"/>
    <meta property="og:type" content="article"/>
    <meta property="og:url" content="{{ request()->fullUrl() }}"/>
    <meta property="og:description" content="{{ $word->seo_description }}"/>
    <meta property="og:image" content="{{ asset('/img/app-logo.jpg') }}"/>
    <meta property="og:image:alt" content="Logo van het Vlaams woordenboek"/>
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}"/>
    <meta property="article:published_time" content="{{ ($word->published_at ?? $word->created_at)->toIso8601String() }}"/>
    <meta property="article:modified_time" content="{{ ($word->updated_at ?? now())->toIso8601String() }}"/>
    <meta property="og:article:author" content="{{ $word->editor->name ?? '' }}"/>
    <meta property="og:section" content="Linguïstiek"/>

    @if ($word->isArchived())
        <meta name="robots" content="noindex, follow"/>
    @endif
@endsection

@section('content')
    <x-definitions.admin-management-nav :word="$word" :articleResource="$articleResource"/>

    <div class="container-fluid py-2">
        <div class="row justify-content-center">
            <div class="col-11 col-xl-10">

                @include('definitions.partials.header')

                <div class="row g-3">
                    @include('definitions.partials.notices')

                    {{-- Main entry --}}
                    <div class="col-lg-9">
                        <article id="article-content">
                            <ul class="nav nav-tabs" id="articleTabs" role="tablist">
                                <x-definitions.tab-link name="beschrijving" label="Betekenis"
                                                        icon="heroicon-o-document-text" active/>

                                <x-definitions.tab-link name="voorbeelden" label="Voorbeelden"
                                                        icon="heroicon-o-light-bulb"
                                                        :count="$exampleCount > 0 ? $exampleCount : null"/>

                                @if ($hasRelated)
                                    <x-definitions.tab-link name="gerelateerd" label="Gerelateerde woorden"
                                                            icon="heroicon-o-link"
                                                            :count="$word->related->count()"/>
                                @endif

                                @if ($hasSources)
                                    <x-definitions.tab-link name="bronnen" label="Bronnen"
                                                            icon="heroicon-o-book-open"/>
                                @endif
                            </ul>

                            <div class="tab-content border border-top-0 bg-white rounded-bottom"
                                 id="articleTabsContent">
                                <x-definitions.tab-pane name="beschrijving" active>
                                    @include('definitions.partials.tab-meaning')
                                </x-definitions.tab-pane>

                                <x-definitions.tab-pane name="voorbeelden">
                                    @include('definitions.partials.tab-examples')
                                </x-definitions.tab-pane>

                                @if ($hasRelated)
                                    <x-definitions.tab-pane name="gerelateerd">
                                        @include('definitions.partials.tab-related')
                                    </x-definitions.tab-pane>
                                @endif

                                @if ($hasSources)
                                    <x-definitions.tab-pane name="bronnen">
                                        @include('definitions.partials.tab-sources')
                                    </x-definitions.tab-pane>
                                @endif
                            </div>
                        </article>

                        <section id="annotations-section" class="border-top mt-3 pt-3">
                            <livewire:article-annotations :article="$word"/>
                        </section>

                        <section id="voting-section" class="border-top mt-3 pt-3">
                            <livewire:voting-component :article="$word"/>
                        </section>

                        @auth
                            <livewire:report-article-modal :article="$word"/>
                        @endauth
                    </div>

                    @include('definitions.partials.sidebar')
                </div>
            </div>
        </div>
    </div>
@endsection
