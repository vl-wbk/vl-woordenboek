<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Article;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class ArticleStatus extends Component
{
    public function __construct(
        private Article $article
    ) {}

    public function render(): View|Closure|string
    {
        return view('components.article-status', data: [
            'article' => $this->article,
        ]);
    }
}
