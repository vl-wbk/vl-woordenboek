<aside class="col-lg-3">

    {{-- Article details --}}
    <section id="article-details" class="border-bottom">
        <div class="d-flex align-items-center color-green gap-2 py-2">
            <x-heroicon-o-information-circle class="icon"/>
            <h2 class="h6 fw-bold mb-0">Gegevens artikel</h2>
        </div>

        <dl class="mb-0 small">
            <div class="d-flex justify-content-between align-items-start gap-3 py-2" id="submitted-by-item">
                <dt class="fw-normal text-muted mb-0">Woordsoort</dt>
                <dd class="fw-bold text-end mb-0 text-muted">
                    {{ $word->partOfSpeech?->name ?? '- geen opgegeven' }}
                </dd>
            </div>

            <livewire:delete-decided-syllables :word="$word"/>

            <div class="d-flex justify-content-between align-items-start gap-3 border-top py-2" id="edited-by-item">
                <dt class="fw-normal text-muted mb-0">Taalregister</dt>
                <dd class="fw-medium text-end mb-0">
                    <span class="badge rounded-pill text-bg-success">
                        <x-heroicon-o-language class="icon icon-sm me-1"/>{{ $word->status->getLabel() }}
                    </span>
                </dd>
            </div>
        </dl>
    </section>

    {{-- Labels (public only) --}}
    @php($publicLabels = $word->labels->reject->private)
    @if ($publicLabels->isNotEmpty())
        <section id="article-labels" class="border-bottom">
            <div class="d-flex align-items-center color-green gap-2 py-3">
                <x-heroicon-o-tag class="icon"/>
                <h2 class="h6 fw-bold mb-0">Labels</h2>
            </div>

            <div id="labels-list" class="pb-2 d-flex flex-wrap gap-1">
                @foreach ($publicLabels as $label)
                    <a href="{{ route('label:show', $label) }}"
                       class="badge rounded-pill text-dark border bg-white text-decoration-none">
                        {{ $label->name }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Regional map --}}
    @if ($word->region_chart)
        @php($chartUrl = asset('storage/' . $word->region_chart))
        <section id="dialect-map" class="border-bottom">
            <div class="d-flex align-items-center gap-2 py-3">
                <x-heroicon-o-map class="icon color-green"/>
                <h2 class="h6 fw-semibold mb-0">Regionale verspreiding</h2>
            </div>

            <div class="pb-2">
                <a href="{{ $chartUrl }}" target="_blank" rel="noopener">
                    <img src="{{ $chartUrl }}"
                         alt="Regionale verspreiding van {{ $word->word }}"
                         class="img-fluid rounded border"
                         loading="lazy"/>
                </a>

                @if ($word->region_chart_source)
                    <p class="text-muted small mt-1 mb-0">Bron: {{ $word->region_chart_source }}</p>
                @endif
            </div>
        </section>
    @endif

    <div class="mt-3">
        <x-thema-list-component :word="$word"/>
    </div>

    {{-- Editorial actions --}}
    <section @class(['border-top mt-3 pt-3' => auth()->check()])>
        <ul class="list-unstyled mb-0">
            @can('create', \App\Models\CorrectionProposal::class)
                <li class="mb-1">
                    <a id="correct-btn"
                       href="{{ route('correction:create', $word) }}"
                       class="text-secondary fw-semibold text-decoration-none small">
                        <x-heroicon-s-pencil-square class="icon me-1"/>
                        {{ auth()->user()->canPerform('artikel beschrijvingen bewerken')
                            ? 'Artikelbeschrijving corrigeren'
                            : 'Correctie beschrijving voorstellen' }}
                    </a>
                </li>
            @endcan

            @auth
                <li class="mb-2">
                    @if ($word->bookmarkers->contains(auth()->user()))
                        <a id="bookmark-btn-remove"
                           href="{{ route('bookmark:remove', $word) }}"
                           class="text-danger fw-semibold text-decoration-none small">
                            <x-heroicon-o-bookmark-slash class="icon me-1"/> Vergeet dit woord
                        </a>
                    @else
                        <a id="bookmark-btn-add"
                           href="{{ route('bookmark:create', $word) }}"
                           class="text-success fw-semibold text-decoration-none small">
                            <x-heroicon-o-bookmark class="icon me-1"/> Bewaar dit woord
                        </a>
                    @endif
                </li>

                <li class="border-top pt-2 mt-2 pb-2">
                    <a id="report-btn"
                       href="#"
                       class="fw-semibold text-danger text-decoration-none small"
                       data-bs-toggle="modal"
                       data-bs-target="#reportModal">
                        <x-tabler-message-report class="icon me-1"/> Tip de redactie
                    </a>
                </li>
            @endauth
        </ul>
    </section>
</aside>
