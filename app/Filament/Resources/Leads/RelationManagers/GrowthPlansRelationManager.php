<?php

namespace App\Filament\Resources\Leads\RelationManagers;

use App\Filament\Resources\GrowthPlans\GrowthPlanResource;
use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GrowthPlansRelationManager extends RelationManager
{
    protected static string $relationship = 'growthPlans';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge(),
                IconColumn::make('custom_strategy_required')
                    ->label('Custom strategy')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->url(fn ($record) => GrowthPlanResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
