<?php

namespace App\Livewire;

use App\Models\Annotation;
use App\Models\Article;
use App\Policies\AnnotationPolicy;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class ArticleAnnotations extends Component
{
    use WithPagination;

    public const PAGE_NAME = 'annotationsPage';
    private const DEFAULT_PER_PAGE = 3;
    public const PER_PAGE_OPTIONS  = [3, 6, 9];

    private const DEFAULT_SORT = 'newest';
    public const SORT_OPTIONS  = [
        'newest' => 'Nieuwste eerst',
        'oldest' => 'Oudste eerst',
    ];

    protected string $paginationTheme = 'bootstrap';

    public Article $article;

    public int $perPage = self::DEFAULT_PER_PAGE;

    public string $sort = self::DEFAULT_SORT;

    #[Validate('nullable|string|max:300')]
    public string $quote = '';

    #[Validate('required|string|min:3|max:2000')]
    public string $body = '';

    #[Validate('boolean')]
    public bool $isPublic = true;

    public function updatedPerPage(mixed $value): void
    {
        $parsed = (int) $value;

        $this->perPage = in_array($parsed, self::PER_PAGE_OPTIONS, true)
            ? $parsed
            : self::DEFAULT_PER_PAGE;

        $this->resetPage(self::PAGE_NAME);
    }

    public function updatedSort(mixed $value): void
    {
        // Never trust client input: fall back to the default for unknown values.
        $this->sort = is_string($value) && array_key_exists($value, self::SORT_OPTIONS)
            ? $value
            : self::DEFAULT_SORT;

        $this->resetPage(self::PAGE_NAME);
    }

    #[Computed]
    public function annotations(): LengthAwarePaginator
    {
        $direction = $this->sort === 'oldest' ? 'asc' : 'desc';

        $paginator = $this->article
            ->annotations()
            ->visibleTo(auth()->user())
            ->with('user:id,name')
            ->orderBy('created_at', $direction)
            ->orderBy('id', $direction) // stable order for identical timestamps
            ->paginate(
                perPage: $this->perPage,
                columns: ['*'],
                pageName: self::PAGE_NAME,
            );

        return $paginator->withPath(url()->current());
    }

    public function clearQuote(): void
    {
        $this->quote = '';
    }

    public function save(): void
    {
        $this->validate();

        $response = Gate::inspect(AnnotationPolicy::CREATE, [Annotation::class, $this->article]);

        if ($response->denied()) {
            $this->addError('body', $response->message());
            return;
        }

        $this->article->annotations()->create([
            'user_id'   => auth()->id(),
            'quote'     => $this->quote !== '' ? $this->quote : null,
            'body'      => $this->body,
            'is_public' => $this->isPublic,
        ]);

        $this->reset('quote', 'body');

        // A new annotation shows up on page 1 when sorting newest-first,
        // and on the last page when sorting oldest-first.
        $this->resetPage(self::PAGE_NAME);
        $this->dispatch('annotation-saved');
    }

    public function delete(int $annotationId): void
    {
        $annotation = $this->article->annotations()->find($annotationId);

        if (! $annotation) {
            return;
        }

        Gate::authorize(AnnotationPolicy::Delete, $annotation);

        $annotation->delete();

        unset($this->annotations);

        if ($this->annotations->isEmpty() && $this->getPage(self::PAGE_NAME) > 1) {
            $this->previousPage(self::PAGE_NAME);
        }
    }

    public function render(): View
    {
        return view('livewire.article-annotations', data: [
            'canCreate' => Gate::inspect(AnnotationPolicy::Create, [Annotation::class, $this->article])
        ]);
    }
}
