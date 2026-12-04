{{-- resources/views/livewire/article-annotations.blade.php --}}
<div id="annotations"
     class="card border shadow-sm overflow-hidden"
     x-data="{ open: false }"
     x-on:annotation-saved.window="open = false">

    @once
        <style>
            /* Secondary actions stay quiet until the row is hovered/focused */
            #annotations .annotation-item .annotation-actions { opacity: 0; transition: opacity .15s; }
            #annotations .annotation-item:hover .annotation-actions,
            #annotations .annotation-item:focus-within .annotation-actions { opacity: 1; }
            @media (hover: none) { #annotations .annotation-item .annotation-actions { opacity: 1; } }

            #annotations .annotation-avatar { width: 1.5rem; height: 1.5rem; font-size: .7rem; line-height: 1; }
            #annotations .annotation-quote {
                border-left: 3px solid var(--bs-success-border-subtle, #a3cfbb);
                background: var(--bs-success-bg-subtle, #d1e7dd);
                background: color-mix(in srgb, var(--bs-success-bg-subtle, #d1e7dd) 45%, transparent);
            }
            #annotations .pager-btn { width: 1.75rem; height: 1.75rem; padding: 0; }

            /* Dashed dividers between annotations */
            #annotations .list-group-item { border-bottom-style: dashed; border-bottom-color: var(--bs-border-color); }
            #annotations .list-group-item:last-child { border-bottom-style: none; }

            /* Borderless sort select that reads as a text control */
            #annotations .sort-select { cursor: pointer; padding-left: .25rem; }
            #annotations .sort-select:hover { color: var(--bs-body-color) !important; }
        </style>
    @endonce

    {{-- Header --}}
    <div class="card-header bg-body d-flex border-bottom-0 align-items-center gap-2 py-2 px-3">
        <x-heroicon-o-chat-bubble-left-ellipsis class="icon color-green"/>
        <h2 class="h6 fw-bold color-green mb-0">Annotaties</h2>

        @if ($this->annotations->total() > 0)
            <span class="badge rounded-pill bg-success-subtle text-success-emphasis fw-medium">
                {{ toHumanReadableNumber($this->annotations->total()) }}
            </span>
        @endif

        <div class="ms-auto d-flex align-items-center gap-2">
            {{-- Sort (only useful with more than one annotation) --}}
            @if ($this->annotations->total() > 1)
                <select wire:model.live="sort"
                        class="sort-select form-select form-select-sm w-auto py-0 border-0 shadow-none bg-transparent text-body-secondary"
                        aria-label="Sorteren">
                    @foreach (\App\Livewire\ArticleAnnotations::SORT_OPTIONS as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            @endif

            @auth
                @if ($canCreate->allowed())
                     <button type="button"
                        class="btn btn-sm py-0 d-inline-flex align-items-center gap-1"
                        x-bind:class="open ? 'btn-light border' : 'btn-outline-success'"
                        x-on:click="open = ! open"
                        x-bind:aria-expanded="open.toString()"
                        aria-controls="annotation-form">
                        <span x-show="!open" class="d-inline-flex align-items-center gap-1">
                            <x-heroicon-m-plus class="icon icon-sm"/> Toevoegen
                        </span>
                        <span x-show="open" x-cloak>annuleren</span>
                    </button>
                @elseif ($canCreate->denied())
                    <span class="badge badge-danger" title="{{ $canCreate->message() }}">
                        <x-heroicon-o-shield-exclamation class="icon icon-sm me-1"/> Uitgeschakeld
                    </span>
                @endif
            @else
                <a href="{{ route('login') }}" class="small text-decoration-none">
                    Meld je aan om te annoteren
                </a>
            @endauth
        </div>
    </div>

    {{-- Form (collapsed by default) --}}
    @if ($canCreate->allowed())
        <form id="annotation-form"
              wire:submit="save"
              x-show="open" x-cloak x-transition.opacity
              class="border-bottom bg-body-tertiary px-3 py-2">

            {{-- Quote picker --}}
            <div class="mb-2 small"
                 wire:key="quote-box-{{ $quote !== '' ? 'has-quote' : 'empty' }}">
                @if ($quote !== '')
                    <div class="annotation-quote d-flex align-items-start gap-2 rounded-end py-1 px-2">
                        <span class="text-body-secondary fst-italic text-truncate min-w-0">{{ $quote }}</span>
                        <button type="button"
                                class="btn-close ms-auto flex-shrink-0"
                                style="font-size: .6rem"
                                x-on:click.stop
                                wire:click="clearQuote"
                                aria-label="Citaat verwijderen"></button>
                    </div>
                @else
                    <div class="d-flex align-items-center gap-2">
                        {{-- mousedown.prevent keeps the text selection alive on click --}}
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary py-0 flex-shrink-0 d-inline-flex align-items-center gap-1"
                                x-on:mousedown.prevent
                                x-on:click="
                                    const sel  = window.getSelection();
                                    const root = document.getElementById('description-text');
                                    const text = sel ? sel.toString().trim() : '';
                                    if (text && sel.rangeCount && root && root.contains(sel.anchorNode)) {
                                        $wire.set('quote', text.slice(0, 300));
                                    }">
                            <x-heroicon-m-pencil-square class="icon icon-sm"/> Selectie overnemen
                        </button>
                        <span class="text-body-tertiary">Selecteer eerst een passage (optioneel)</span>
                    </div>
                @endif
            </div>

            <textarea wire:model="body" rows="2"
                      class="form-control bg-white b form-control-sm @error('body') is-invalid @enderror"
                      placeholder="Schrijf een annotatie…"
                      aria-label="Annotatie"></textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div class="d-flex align-items-center justify-content-between mt-2">
                <div class="form-check form-switch small mb-0">
                    <input class="form-check-input" type="checkbox" role="switch"
                           id="annotation-public" wire:model="isPublic">
                    <label class="form-check-label text-body-secondary" for="annotation-public">
                        Zichtbaar voor iedereen
                    </label>
                </div>

                <button type="submit" class="btn btn-sm btn-success px-3 py-0"
                        wire:loading.attr="disabled" wire:target="save">
                    <span wire:loading.remove wire:target="save">Opslaan</span>
                    <span wire:loading wire:target="save">Bezig…</span>
                </button>
            </div>
        </form>
    @endif

    {{-- List --}}
    <ul class="list-group list-group-flush border-0 small" wire:loading.class="opacity-50" wire:target="sort,perPage,previousPage,nextPage,gotoPage">
        @forelse ($this->annotations as $annotation)
            <li class="list-group-item annotation-item d-flex gap-2 px-3 py-2"
                wire:key="annotation-{{ $annotation->id }}">

                {{-- Avatar --}}
                <span class="annotation-avatar rounded-circle bg-success-subtle text-success-emphasis fw-semibold d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                      aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($annotation->user->name ?? config('app.name'), 0, 2)) }}
                </span>

                <div class="min-w-0 flex-grow-1">
                    {{-- Meta: who & when (secondary) --}}
                    <div class="d-flex align-items-center gap-1 lh-sm mb-1">
                        <span class="fw-semibold text-body-emphasis">{{ $annotation->user->name ?? config('app.name') }}</span>
                        <time class="text-body-tertiary"
                              datetime="{{ $annotation->created_at->toIso8601String() }}"
                              style="font-size: .85em">
                            {{ $annotation->created_at->translatedFormat('d M Y') }}
                        </time>

                        @unless ($annotation->is_public)
                            <span class="badge bg-body-secondary text-body-secondary fw-normal d-inline-flex align-items-center gap-1"
                                  title="Alleen zichtbaar voor jou">
                                <x-heroicon-o-lock-closed class="icon icon-sm"/> Privé
                            </span>
                        @endunless

                        @can (\App\Policies\AnnotationPolicy::Delete, $annotation)
                            <span class="annotation-actions ms-auto">
                                <button type="button"
                                        class="btn btn-link btn-sm p-0 text-body-tertiary link-danger text-decoration-none d-inline-flex align-items-center gap-1"
                                        style="font-size: .85em"
                                        wire:click="delete({{ $annotation->id }})"
                                        wire:confirm="Deze annotatie verwijderen?">
                                    <x-heroicon-o-trash class="icon icon-sm"/> Verwijderen
                                </button>
                            </span>
                        @endcan
                    </div>

                    {{-- Quote (context) --}}
                    @if ($annotation->quote)
                        <div class="annotation-quote rounded-end py-1 px-2 mb-1 text-body-secondary fst-italic text-truncate">
                            {{ $annotation->quote }}
                        </div>
                    @endif

                    {{-- Body (primary) --}}
                    <div class="text-body-emphasis text-break">{!! nl2br(e($annotation->body)) !!}</div>
                </div>
            </li>
        @empty
            <li class="list-group-item text-center text-body-tertiary py-4">
                <x-heroicon-o-chat-bubble-left-ellipsis class="icon mb-1 opacity-50"/>
                <div>Nog geen annotaties</div>
                @auth
                    <div style="font-size: .85em">Selecteer een passage in de tekst en voeg de eerste toe.</div>
                @endauth
            </li>
        @endforelse
    </ul>

    {{-- Footer: per-page (left) | pagination (right) --}}
    @if ($this->annotations->total() > 0)
        @php $showPerPage = $this->annotations->total() > min(\App\Livewire\ArticleAnnotations::PER_PAGE_OPTIONS); @endphp

        <div class="card-footer bg-body-tertiary d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2 small">

            {{-- Zone 1: per page --}}
            @if ($showPerPage)
                <div class="d-flex align-items-center gap-2">
                    <span class="text-body-secondary">Per pagina</span>
                    <div class="btn-group btn-group-sm" role="group" aria-label="Aantal per pagina">
                        @foreach (\App\Livewire\ArticleAnnotations::PER_PAGE_OPTIONS as $option)
                            <button type="button"
                                    wire:click="$set('perPage', {{ $option }})"
                                    wire:key="per-page-{{ $option }}"
                                    class="btn py-0 {{ (int) $perPage === (int) $option ? 'btn-secondary' : 'btn-outline-secondary bg-body' }}"
                                    aria-pressed="{{ (int) $perPage === (int) $option ? 'true' : 'false' }}">
                                {{ $option }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Zone 2: range + prev/next --}}
            <div class="d-flex align-items-center gap-2 ms-auto {{ $showPerPage ? 'ps-3 border-start' : '' }}">
                <span class="text-body-secondary">
                    <span class="fw-semibold text-body-emphasis">{{ $this->annotations->firstItem() }}–{{ $this->annotations->lastItem() }}</span>
                    van {{ $this->annotations->total() }}
                </span>

                @if ($this->annotations->hasPages())
                    <div class="d-flex align-items-center gap-1">
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary bg-body pager-btn d-inline-flex align-items-center justify-content-center"
                                wire:click="previousPage('annotationsPage')"
                                x-on:click="$el.closest('#annotations').scrollIntoView({ behavior: 'smooth', block: 'nearest' })"
                                @disabled($this->annotations->onFirstPage())
                                aria-label="Vorige pagina">
                            <x-heroicon-m-chevron-left class="icon icon-sm"/>
                        </button>

                        <button type="button"
                                class="btn btn-sm btn-outline-secondary bg-body pager-btn d-inline-flex align-items-center justify-content-center"
                                wire:click="nextPage('annotationsPage')"
                                x-on:click="$el.closest('#annotations').scrollIntoView({ behavior: 'smooth', block: 'nearest' })"
                                @disabled(! $this->annotations->hasMorePages())
                                aria-label="Volgende pagina">
                            <x-heroicon-m-chevron-right class="icon icon-sm"/>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
