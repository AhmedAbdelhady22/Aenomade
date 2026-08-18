<?php

namespace App\Filament\Resources\AuditQuestions\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AuditQuestionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('audit_category_id')
                    ->numeric(),
                TextEntry::make('key')
                    ->placeholder('-'),
                TextEntry::make('question'),
                TextEntry::make('help_text')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->badge(),
                IconEntry::make('is_required')
                    ->boolean(),
                TextEntry::make('dependsOnQuestion.id')
                    ->label('Depends on question')
                    ->placeholder('-'),
                TextEntry::make('dependsOnOption.id')
                    ->label('Depends on option')
                    ->placeholder('-'),
                TextEntry::make('depends_on_operator')
                    ->placeholder('-'),
                TextEntry::make('depends_on_value')
                    ->listWithLineBreaks()
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('weight')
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
