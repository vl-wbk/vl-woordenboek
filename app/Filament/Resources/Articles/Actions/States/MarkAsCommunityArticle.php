<?php

declare(strict_types=1);

namespace App\Filament\Resources\Articles\Actions\States;

use App\Enums\ArticleStates;
use App\Filament\Resources\Articles\Pages\ViewWord;
use App\Models\Article;
use App\Policies\ArticlePolicy;
use Filament\Actions\Action;
use Filament\Forms\Components\Toggle;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;


final class MarkAsCommunityArticle extends Action
{
    public static function getDefaultName(): string
    {
        return 'mark-as-community-article';
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->label('Community artikel');
        $this->icon(Heroicon::OutlinedGlobeEuropeAfrica);
        $this->successNotificationTitle('Gepubliceerd als community artikel');

        $this->authorize(ArticlePolicy::MarkArticle, $this->record);
        $this->modalConfiguration();

        $this->schema([
            Toggle::make('next')
                ->label('Ik wens tevens ook het volgende artikel te beoordelen')
                ->visible(fn (Article $record): bool => $this->selectNextSuggestion($record) !== null)
                ->onColor('success')
                ->offColor('danger')
                ->onIcon(Heroicon::Check)
                ->offIcon(Heroicon::XCircle),
        ]);

        $this->action(function (Article $record, array $data): void {
            $record->articleStatus()->transitionToCommunityArticle();

            $this->success();
        });

        $this->successRedirectUrl(function (Article $record, array $data): ?string {
            $next = ($data['next'] ?? false) ? $this->selectNextSuggestion($record) : null;

            return $next !== null ? ViewWord::getUrl(['record' => $next]) : null;
        });
    }

    protected function modalConfiguration(): void
    {
        $this->requiresConfirmation();
        $this->modalHeading('Publiceren als community artikel');
        $this->modalDescription('U staat op het punt om een onbewerkte suggestie te publiceren als community artikel. Weet je zeker dat je dit wilt doen?');
        $this->modalCloseButton(false);
    }

    protected function selectNextSuggestion(Article $record): ?Article
    {
        return Article::where('id', '>', $record->id)
            ->whereIn('state', [ArticleStates::New, ArticleStates::ExternalData])
            ->orderBy('id')
            ->first();
    }
}
