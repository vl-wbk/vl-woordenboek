<?php

declare(strict_types=1);

namespace App\States\Articles;

use App\Concerns\HandlesDatabaseTransactions;
use App\Enums\ArticleStates;
use App\Exceptions\DatabaseTransactionException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Override;
use Throwable;

/**
 * The NewState class represents the initial state of an article when it is first created.
 * It encapsulates the behavior specific to a freshly created article, particularly how it can transition to a state where editing is permitted.
 * This state class builds on the common functionality provided by its parent, ArticleState, to ensure that the article's state is managed consistently.
 *
 * The transitionToEditing method defined here allows an article in the New state to move into an editable state by performing a database transaction.
 * Within this transaction, the current user becomes associated as the article's editor, and the article's state is updated to indicate that work on it has started.
 * This approach of bundling related state changes within a transaction helps maintain data integrity by ensuring that all required changes occur together.
 *
 * @package App\States\Articles
 */
final class Suggestion extends ArticleState
{
    use HandlesDatabaseTransactions;

    /**
     * @throws Throwable when the database transaction couldn't complete successfully
     */
    public function transitionToEditorialQueue(): bool
    {
        return $this->executeInTransaction(function (): bool {
            return $this->article->update(['state' => ArticleStates::EditorialQueue]);
        });
    }

    public function transitionToCommunityArticle(): bool
    {
        return $this->executeInTransaction(fn (): bool => $this->article->update(attributes: [
            'state' => ArticleStates::CommunityPublication,
            'publisher_id' => auth()->user()->getAuthIdentifier(),
            'published_at' => now()
        ]));
    }
}
