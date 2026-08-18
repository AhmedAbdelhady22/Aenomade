<?php

namespace App\Filament\Resources\ScoringRules;

use App\Filament\Resources\ScoringRules\Pages\CreateScoringRule;
use App\Filament\Resources\ScoringRules\Pages\EditScoringRule;
use App\Filament\Resources\ScoringRules\Pages\ListScoringRules;
use App\Filament\Resources\ScoringRules\Pages\ViewScoringRule;
use App\Filament\Resources\ScoringRules\Schemas\ScoringRuleForm;
use App\Filament\Resources\ScoringRules\Schemas\ScoringRuleInfolist;
use App\Filament\Resources\ScoringRules\Tables\ScoringRulesTable;
use App\Models\ScoringRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ScoringRuleResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'name';

    protected static string|UnitEnum|null $navigationGroup = 'Growth Engine';

    protected static ?int $navigationSort = 4;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static ?string $model = ScoringRule::class;

    protected static bool $shouldRegisterNavigation = false;

    public static function canViewAny(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ScoringRuleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ScoringRuleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ScoringRulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListScoringRules::route('/'),
            'create' => CreateScoringRule::route('/create'),
            'view' => ViewScoringRule::route('/{record}'),
            'edit' => EditScoringRule::route('/{record}/edit'),
        ];
    }
}
