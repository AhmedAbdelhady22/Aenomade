<?php

namespace App\Filament\Resources\Audits\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AuditInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('id')
                    ->label('ID'),
                TextEntry::make('industry.name')
                    ->label('Industry')
                    ->placeholder('-'),
                TextEntry::make('business_stage')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('goal')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('overall_score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('confidence_score')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('score_label')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('category_scores')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('ip_hash')
                    ->placeholder('-'),
                TextEntry::make('user_agent')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('completed_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
