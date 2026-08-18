<?php

namespace App\Filament\Resources\GrowthPlans\Schemas;

use App\Enums\BudgetRange;
use App\Enums\GrowthPlanStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GrowthPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('audit_id')
                    ->relationship('audit', 'id'),
                Select::make('lead_id')
                    ->relationship('lead', 'name')
                    ->default(null),
                TextInput::make('title')
                    ->required(),
                Textarea::make('summary')
                    ->default(null)
                    ->columnSpanFull(),
                Select::make('status')
                    ->options(GrowthPlanStatus::class)
                    ->default('draft')
                    ->required(),
                Select::make('budget_range')
                    ->options(BudgetRange::class)
                    ->default(null),
                TextInput::make('timeline')
                    ->default(null),
                Textarea::make('digital_presence')
                    ->default(null)
                    ->maxLength(2000)
                    ->columnSpanFull(),
                Toggle::make('custom_strategy_required')
                    ->required(),
            ]);
    }
}
