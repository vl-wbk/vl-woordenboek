<?php

declare(strict_types=1);

namespace App\States\Articles;

use App\Concerns\HandlesDatabaseTransactions;
use Throwable;
use App\Enums\ArticleStates;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Override;

final class EditorialQueue extends ArticleState
{
    use HandlesDatabaseTransactions;

    #[Override]
    public function transitionToEditing(?string $reason = null, ?User $editor = null): bool
    {
        return $this->executeInTransaction(function () use ($editor): bool {
            return $this->article->update(attributes: [
                'state' => ArticleStates::Draft,
                'editor_id' => $editor->getAuthIdentifier(),
            ]);
        });
    }
}
