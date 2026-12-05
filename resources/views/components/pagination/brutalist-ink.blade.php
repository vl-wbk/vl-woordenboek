@if ($paginator->hasPages())
    <nav aria-label="Paginatie" class="mt-1">
        <ul class="pagination pagination-sm flex-wrap align-items-center justify-content-end gap-2 mb-0">

            {{-- Vorige --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link rounded-3 border border-secondary-subtle bg-body-tertiary text-body-tertiary px-3 py-1.5 d-inline-flex align-items-center gap-1"
                          style="margin-left: 0 !important;">
                        <x-heroicon-m-chevron-left style="width: .9rem; height: .9rem;"/>
                        <span>vorige</span>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a href="{{ $paginator->previousPageUrl() }}"
                       rel="prev"
                       aria-label="@lang('pagination.previous')"
                       class="page-link rounded-3 border border-dark-subtle bg-body text-body-emphasis px-3 py-1.5 fw-medium d-inline-flex align-items-center gap-1 position-relative overflow-hidden"
                       style="margin-left: 0 !important; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                        <svg class="position-absolute bottom-0 start-0 pe-none"
                             width="42"
                             height="28"
                             viewBox="0 0 42 28"
                             fill="none"
                             preserveAspectRatio="none"
                             aria-hidden="true">
                            <path d="M0 6C7 4 11 11 19 11C27 11 34 9 36 15C38 21 31 24 30 28H0V6Z"
                                  fill="currentColor"
                                  class="text-dark"
                                  fill-opacity="0.07"/>
                        </svg>
                        <x-heroicon-m-chevron-left class="position-relative" style="width: .9rem; height: .9rem;"/>
                        <span class="position-relative">vorige</span>
                    </a>
                </li>
            @endif

            {{-- Paginanummers --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link border-0 bg-transparent text-body-tertiary px-1.5 py-1.5 font-monospace"
                              style="margin-left: 0 !important;">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link rounded-3 border border-dark bg-success text-white px-3 py-1.5 fw-semibold font-monospace position-relative overflow-hidden"
                                      style="margin-left: 0 !important; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .24);">
                                    <svg class="position-absolute top-0 end-0 pe-none"
                                         width="28"
                                         height="24"
                                         viewBox="0 0 28 24"
                                         fill="none"
                                         preserveAspectRatio="none"
                                         aria-hidden="true">
                                        <path d="M10 0H28V19C23 21 20 16 14 16C9 16 6 17 5 12C4 8 10 5 10 0Z"
                                              fill="currentColor"
                                              class="text-dark"
                                              fill-opacity="0.11"/>
                                    </svg>
                                    <span class="position-relative">{{ $page }}</span>
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $url }}"
                                   class="page-link rounded-3 border border-dark-subtle bg-body text-body-emphasis px-3 py-1.5 fw-medium font-monospace"
                                   style="margin-left: 0 !important; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Volgende --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a href="{{ $paginator->nextPageUrl() }}"
                       rel="next"
                       aria-label="@lang('pagination.next')"
                       class="page-link rounded-3 border border-dark-subtle bg-body text-body-emphasis px-3 py-1.5 fw-medium d-inline-flex align-items-center gap-1 position-relative overflow-hidden"
                       style="margin-left: 0 !important; box-shadow: 2px 2px 0 rgba(var(--bs-dark-rgb), .14);">
                        <svg class="position-absolute top-0 end-0 pe-none"
                             width="42"
                             height="28"
                             viewBox="0 0 42 28"
                             fill="none"
                             preserveAspectRatio="none"
                             aria-hidden="true">
                            <path d="M12 0H42V23C36 25 32 19 24 19C16 19 9 21 7 15C5 10 12 5 12 0Z"
                                  fill="currentColor"
                                  class="text-dark"
                                  fill-opacity="0.07"/>
                        </svg>
                        <span class="position-relative">volgende</span>
                        <x-heroicon-m-chevron-right class="position-relative" style="width: .9rem; height: .9rem;"/>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link rounded-3 border border-secondary-subtle bg-body-tertiary text-body-tertiary px-3 py-1.5 d-inline-flex align-items-center gap-1"
                          style="margin-left: 0 !important;">
                        <span>volgende</span>
                        <x-heroicon-m-chevron-right style="width: .9rem; height: .9rem;"/>
                    </span>
                </li>
            @endif

        </ul>
    </nav>
@endif
