<?php

namespace App\Filament\Resources\AuditQuestions\Schemas;

use App\Enums\QuestionType;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AuditQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('audit_category_id')
                    ->required()
                    ->numeric(),
                TextInput::make('key')
                    ->required()
                    ->maxLength(120)
                    ->unique(ignoreRecord: true)
                    ->helperText('Stable identifier used by contradiction logic, analytics, and question flow.'),
                TextInput::make('question')
                    ->required(),
                Textarea::make('help_text')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('type')
                    ->options(QuestionType::class)
                    ->required(),
                Toggle::make('is_required')
                    ->required(),
                Select::make('depends_on_question_id')
                    ->relationship('dependsOnQuestion', 'id')
                    ->default(null),
                Select::make('depends_on_option_id')
                    ->relationship('dependsOnOption', 'id')
                    ->default(null),
                TextInput::make('depends_on_operator')
                    ->default(null),
                TagsInput::make('depends_on_value')
                    ->helperText('Option values that satisfy this dependency, such as no or yes.')
                    ->columnSpanFull(),
                TextInput::make('weight')
                    ->required()
                    ->numeric()
                    ->default(1.0),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
