<?php

namespace App\Filament\Resources\CaseStudies\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CaseStudyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('industry_id')
                    ->relationship('industry', 'name')
                    ->default(null),
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('client_name')
                    ->required(),
                Textarea::make('challenge')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('diagnosis')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('strategy')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('execution')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('results')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('lessons')
                    ->default(null)
                    ->columnSpanFull(),
                TagsInput::make('visual_work')
                    ->helperText('Optional list of visual-work labels or asset references.')
                    ->reorderable()
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->required(),
                Toggle::make('is_demo')
                    ->required(),
                Toggle::make('is_published')
                    ->required(),
                DateTimePicker::make('published_at'),
                TextInput::make('meta_title')
                    ->default(null),
                Textarea::make('meta_description')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
