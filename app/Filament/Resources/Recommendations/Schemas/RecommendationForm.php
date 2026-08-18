<?php

namespace App\Filament\Resources\Recommendations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RecommendationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('audit_category_id')
                    ->numeric()
                    ->default(null),
                Select::make('service_id')
                    ->relationship('service', 'name')
                    ->default(null),
                TextInput::make('title')
                    ->required(),
                TextInput::make('summary')
                    ->default(null),
                Textarea::make('body')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('min_score')
                    ->numeric()
                    ->default(null),
                TextInput::make('max_score')
                    ->numeric()
                    ->default(null),
                TextInput::make('impact')
                    ->required()
                    ->numeric()
                    ->default(5),
                TextInput::make('urgency')
                    ->required()
                    ->numeric()
                    ->default(5),
                TextInput::make('effort')
                    ->required()
                    ->numeric()
                    ->default(5),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
