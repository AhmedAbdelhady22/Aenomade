<?php

namespace App\Filament\Resources\GrowthPlans;

use App\Filament\Resources\GrowthPlans\Pages\CreateGrowthPlan;
use App\Filament\Resources\GrowthPlans\Pages\EditGrowthPlan;
use App\Filament\Resources\GrowthPlans\Pages\ListGrowthPlans;
use App\Filament\Resources\GrowthPlans\Pages\ViewGrowthPlan;
use App\Filament\Resources\GrowthPlans\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\GrowthPlans\Schemas\GrowthPlanForm;
use App\Filament\Resources\GrowthPlans\Schemas\GrowthPlanInfolist;
use App\Filament\Resources\GrowthPlans\Tables\GrowthPlansTable;
use App\Models\GrowthPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GrowthPlanResource extends Resource
{
    protected static ?string $model = GrowthPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return GrowthPlanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return GrowthPlanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GrowthPlansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGrowthPlans::route('/'),
            'create' => CreateGrowthPlan::route('/create'),
            'view' => ViewGrowthPlan::route('/{record}'),
            'edit' => EditGrowthPlan::route('/{record}/edit'),
        ];
    }
}
