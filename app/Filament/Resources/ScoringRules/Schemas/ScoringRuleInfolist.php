<?php

namespace App\Filament\Resources\ScoringRules\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ScoringRuleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('audit_category_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('audit_question_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('audit_option_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('conditions')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('score_impact')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('recommendation.title')
                    ->label('Recommendation')
                    ->placeholder('-'),
            ]);
    }
}
