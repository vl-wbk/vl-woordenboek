<?php

declare(strict_types=1);

namespace App\Filament\Resources\Articles\Actions\States;

use App\Enums\ArticleStates;
use App\Filament\Resources\Articles\Pages\ViewWord;
use App\Models\Article;
use App\Policies\ArticlePolicy;
use Auth;
use Filament\Actions\Action;
use Filament\Forms\Components\Toggle;
use Filament\Support\Icons\Heroicon;

final class MarkAsEditorialArticle extends Action
{
    public static function getDefaultName(): string
    {
        return 'mark-as-editorial-article';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Redactioneel artikel');
        $this->authorize(ArticlePolicy::MarkArticle, $this->record);
        $this->icon(Heroicon::OutlinedPencilSquare);

        // Modal configuration
        $this->requiresConfirmation();
        $this->modalHeading('In de redactie plaatsen');
        $this->modalCloseButton(false);
        $this->modalDescription('U staat op het punt om een suggestie in de redactionele wachtrij te plaatsen zodat redacteurs ermee aan de slag kunnen. Weet je zeker dat je dit wilt doen?');

        $this->schema($this->configureActionForm());
        $this->action(fn (Article $record, array $data) => $this->performAction($record, $data));

        $this->successRedirectUrl(function (Article $record, array $data): ?string {
            $next = ($data['next'] ?? false) ? $this->selectNextSuggestion($record) : null;

            return $next !== null ? ViewWord::getUrl(['record' => $next]) : null;
        });
    }

    protected function selectNextSuggestion(Article $record): ?Article
    {
        return Article::where('id', '>', $record->id)
            ->whereIn('state', [ArticleStates::New, ArticleStates::ExternalData])
            ->orderBy('id')
            ->first();
    }

    protected function performAction(Article $record, array $data): void
    {
        $record->articleStatus()->transitionToEditorialQueue();
        $this->success();
    }

    protected function configureActionForm(): array
    {
        return [
            Toggle::make('next')
                ->label('Ik wens tevens ook het volgende artikel te beoordelen')
                ->visible(fn (Article $record): bool => $this->selectNextSuggestion($record) !== null)
                ->onColor('success')
                ->onIcon(Heroicon::Check)
                ->offColor('danger')
                ->offIcon(Heroicon::XCircle),
        ];
    }
}
