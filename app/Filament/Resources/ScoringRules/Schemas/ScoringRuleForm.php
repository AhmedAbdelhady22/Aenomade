<?php

namespace App\Filament\Resources\ScoringRules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ScoringRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('audit_category_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('audit_question_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('audit_option_id')
                    ->numeric()
                    ->default(null),
                TextInput::make('name')
                    ->required(),
                Textarea::make('conditions')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('score_impact')
                    ->numeric()
                    ->default(null),
                Toggle::make('is_active')
                    ->required(),
                Select::make('recommendation_id')
                    ->relationship('recommendation', 'title')
                    ->default(null),
            ]);
    }
}
