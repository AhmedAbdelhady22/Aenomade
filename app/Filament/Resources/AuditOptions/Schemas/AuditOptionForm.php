<?php

namespace App\Filament\Resources\AuditOptions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuditOptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('audit_question_id')
                    ->required()
                    ->numeric(),
                TextInput::make('label')
                    ->required(),
                TextInput::make('value')
                    ->required(),
                TextInput::make('score')
                    ->numeric()
                    ->default(null),
                TextInput::make('confidence_modifier')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
