<?php

namespace App\Filament\Resources\Audits\Schemas;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Enums\ScoreLabel;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AuditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('industry_id')
                    ->relationship('industry', 'name')
                    ->default(null),
                Select::make('business_stage')
                    ->options(BusinessStage::class)
                    ->default(null),
                Select::make('goal')
                    ->options(BusinessGoal::class)
                    ->default(null),
                TextInput::make('overall_score')
                    ->numeric()
                    ->default(null),
                TextInput::make('confidence_score')
                    ->numeric()
                    ->default(null),
                Select::make('score_label')
                    ->options(ScoreLabel::class)
                    ->default(null),
                Textarea::make('category_scores')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(AuditStatus::class)
                    ->default('started')
                    ->required(),
                TextInput::make('ip_hash')
                    ->default(null),
                Textarea::make('user_agent')
                    ->default(null)
                    ->columnSpanFull(),
                DateTimePicker::make('completed_at'),
            ]);
    }
}
