<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Articles;

use App\Models\Article;
use App\Models\Label;
use App\Queries\Labels\LabelAnalytics;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as SupportCollection;
use Spatie\RouteAttributes\Attributes\Get;
use Stringable;
use Symfony\Component\HttpFoundation\Response;

final readonly class LabelController
{
    /**
     * @var list<int>
     */
    private const array PER_PAGE_OPTIONS = [7, 14, 21];

    #[Get(uri: '/labels', name: 'label:index')]
    public function index(Request $request): Renderable
    {
        $query = Label::query()
            ->where('private', false)
            ->withCount('articles')
            ->when($request->string('zoekterm')->trim()->toString(), function ($query, string $zoekterm): void {
                $query->where(function ($q) use ($zoekterm): void {
                    $q->where('name', 'like', "%{$zoekterm}%")
                        ->orWhere('description', 'like', "%{$zoekterm}%");
                });
            });

        $totalArticlesCount = (clone $query)
            ->withCount('articles')
            ->get()
            ->sum('articles_count');

        $labels = (clone $query)
            ->when($request->string('sortering')->toString(), function ($query, string $sortering): void {
                match ($sortering) {
                    'woorden' => $query->orderByDesc('articles_count'),
                    'recent' => $query->orderByDesc('updated_at'),
                    default => $query->orderBy('name'),
                };
            }, function ($query): void {
                $query->orderBy('name');
            })
            ->paginate(12)
            ->withQueryString();

        return view('definitions.labels.index', [
            'labels' => $labels,
            'totalArticlesCount' => $totalArticlesCount,
        ]);
    }

    #[Get(uri: 'label/{label}', name: 'label:show')]
    public function show(Request $request, Label $label, LabelAnalytics $labelAnalytics): Renderable
    {
        abort_if($label->private, Response::HTTP_NOT_FOUND);

        return view('definitions.labels.show', data: [
            'label' => $label,
            'relatedArticles' => $this->getRelatedArticleSearch($request, $label),
            'popularWord' => $label->articles()->published()->orderByDesc('views')->first(),
            'letters' => $this->getLetterCounts($label),
            'perPageOptions' => self::PER_PAGE_OPTIONS,
            'relatedLabels' => $this->getRelatedLabels($label),
            'analytics' => $labelAnalytics->fetch(label: $label),
        ]);
    }

    /**
     * @return LengthAwarePaginator<int, Article>
     */
    private function getRelatedArticleSearch(Request $request, Label $label): LengthAwarePaginator
    {
        $searchInput = $request->string('zoekterm')->trim()->toString();
        $letter = strtoupper($request->string('letter')->trim()->toString());
        $sorting = $this->getSortBy($request->string('sortering'));
        $perPage = $this->resolvePerPage($request);

        return $label->articles()
            ->published()
            ->when($searchInput !== '', function ($query) use ($searchInput): void {
                $query->where(function ($subQuery) use ($searchInput): void {
                    $subQuery->where('word', 'LIKE', "%{$searchInput}%")
                        ->orWhere('keywords', 'LIKE', "%{$searchInput}%");
                });
            })
            ->when(
                preg_match('/^[A-Z]$/', $letter) === 1,
                fn ($query) => $query->where('word', 'LIKE', $letter.'%'),
            )
            ->orderBy($sorting['column'], $sorting['order'])
            ->fastPaginate($perPage)
            ->withQueryString()
            ->fragment('woorden');
    }

    /**
     * @return SupportCollection<string, int>
     */
    private function getLetterCounts(Label $label): SupportCollection
    {
        return $label->articles()
            ->published()
            ->selectRaw('UPPER(LEFT(word, 1)) COLLATE utf8mb4_0900_ai_ci as letter, COUNT(*) as total')
            ->groupBy('letter')
            ->pluck('total', 'letter');
    }

    /**
     * @return Collection<int, Label>
     */
    private function getRelatedLabels(Label $label): Collection
    {
        return Label::query()
            ->where('private', false)
            ->whereKeyNot($label->getKey())
            ->whereHas('articles', fn ($query) => $query
                ->published()
                ->whereHas('labels', fn ($subQuery) => $subQuery->whereKey($label->getKey())))
            ->withCount(['articles' => fn ($query) => $query->published()])
            ->orderByDesc('articles_count')
            ->limit(8)
            ->get();
    }

    private function resolvePerPage(Request $request): int
    {
        $requested = (int) $request->query('per_pagina');

        return in_array($requested, self::PER_PAGE_OPTIONS, true)
            ? $requested
            : self::PER_PAGE_OPTIONS[0];
    }

    /**
     * @return array{column: string, order: string}
     */
    private function getSortBy(?Stringable $sort): array
    {
        return match ($sort?->toString()) {
            'populariteit' => ['column' => 'views', 'order' => 'DESC'],
            'recent' => ['column' => 'published_at', 'order' => 'DESC'],
            default => ['column' => 'word', 'order' => 'ASC'],
        };
    }
}
