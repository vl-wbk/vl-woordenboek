<div>
    @if ($article->isCommunityPublication())
        <span class="badge rounded-2 bg-warning-subtle border border-warning-subtle text-warning-emphasis fw-medium d-inline-flex align-items-center gap-1">
            <x-heroicon-o-document-text class="icon-sm flex-shrink-0" aria-hidden="true"/>
            <span>Community artikel</span>
        </span>
    @elseif ($article->isPublished())
        <span class="badge rounded-2 bg-success-subtle border border-success-subtle text-success-emphasis fw-medium d-inline-flex align-items-center gap-1">
        <x-heroicon-o-document-text class="icon-sm flex-shrink-0" aria-hidden="true"/>
            <span>Redactioneel artikel</span>
        </span>
    @elseif ($article->isArchived())
        <span class="badge rounded-2 bg-danger-subtle border border-danger-subtle text-danger-emphasis fw-medium d-inline-flex align-items-center gap-1">
            <x-heroicon-o-document-text class="icon-sm flex-shrink-0" aria-hidden="true"/>
            <span>Gearchiveerd artikel</span>
        </span>
    @else
        <span class="badge rounded-2 bg-primary-subtle border border-primary-subtle text-primary-emphasis fw-medium d-inline-flex align-items-center gap-1">
            <x-heroicon-o-document-text class="icon-sm flex-shrink-0" aria-hidden="true"/>
            <span>{{ $article->state->getLabel() }}</span>
        </span>
    @endif
</div>
