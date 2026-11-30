<?php

declare(strict_types=1);

namespace App\Filament\Resources\Articles\Schema;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;

final readonly class ArticleRelationInfolist
{
    public static function make(Schema $schema): Schema
    {
        return $schema->components(components: [
            Section::make()
                ->columns(12)
                ->schema(components: [
                    TextEntry::make('word')
                        ->label('Artikel')
                        ->size(TextSize::Large)
                        ->weight(FontWeight::ExtraBold)
                        ->columnSpan(4)
                        ->url(fn (Article $article): string => ArticleResource::getUrl('view', parameters: ['record' => $article]))
                        ->color('primary'),

                    TextEntry::make('state')
                        ->label('Status')
                        ->columnSpan(2)
                        ->badge(),

                    TextEntry::make('author.name')
                        ->label('Ingezonden door')
                        ->placeholder('Onbekende gebruiker')
                        ->columnSpan(2),

                    TextEntry::make('editor.name')
                        ->label('Toegewezen redacteur')
                        ->placeholder('Niet bekend')
                        ->columnSpan(2),

                    TextEntry::make('updated_at')
                        ->label('Laatste aanpassing')
                        ->columnSpan(2)
                        ->since(),
                ]),
        ]);
    }
}
