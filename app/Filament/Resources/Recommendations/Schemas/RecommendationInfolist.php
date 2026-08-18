<?php

namespace App\Filament\Resources\Recommendations\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RecommendationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('audit_category_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('service.name')
                    ->label('Service')
                    ->placeholder('-'),
                TextEntry::make('title'),
                TextEntry::make('summary')
                    ->placeholder('-'),
                TextEntry::make('body')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('min_score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('max_score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('impact')
                    ->numeric(),
                TextEntry::make('urgency')
                    ->numeric(),
                TextEntry::make('effort')
                    ->numeric(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('sort_order')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
