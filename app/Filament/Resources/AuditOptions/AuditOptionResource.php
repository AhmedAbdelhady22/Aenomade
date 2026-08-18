<?php

namespace App\Filament\Resources\AuditOptions;

use App\Filament\Resources\AuditOptions\Pages\CreateAuditOption;
use App\Filament\Resources\AuditOptions\Pages\EditAuditOption;
use App\Filament\Resources\AuditOptions\Pages\ListAuditOptions;
use App\Filament\Resources\AuditOptions\Pages\ViewAuditOption;
use App\Filament\Resources\AuditOptions\Schemas\AuditOptionForm;
use App\Filament\Resources\AuditOptions\Schemas\AuditOptionInfolist;
use App\Filament\Resources\AuditOptions\Tables\AuditOptionsTable;
use App\Models\AuditOption;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AuditOptionResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'label';

    protected static string|UnitEnum|null $navigationGroup = 'Growth Engine';

    protected static ?int $navigationSort = 3;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static ?string $model = AuditOption::class;

    public static function form(Schema $schema): Schema
    {
        return AuditOptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AuditOptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AuditOptionsTable::configure($table);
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
            'index' => ListAuditOptions::route('/'),
            'create' => CreateAuditOption::route('/create'),
            'view' => ViewAuditOption::route('/{record}'),
            'edit' => EditAuditOption::route('/{record}/edit'),
        ];
    }
}
