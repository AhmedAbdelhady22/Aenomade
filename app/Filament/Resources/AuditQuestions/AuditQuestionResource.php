<?php

namespace App\Filament\Resources\AuditQuestions;

use App\Filament\Resources\AuditQuestions\Pages\CreateAuditQuestion;
use App\Filament\Resources\AuditQuestions\Pages\EditAuditQuestion;
use App\Filament\Resources\AuditQuestions\Pages\ListAuditQuestions;
use App\Filament\Resources\AuditQuestions\Pages\ViewAuditQuestion;
use App\Filament\Resources\AuditQuestions\RelationManagers\OptionsRelationManager;
use App\Filament\Resources\AuditQuestions\Schemas\AuditQuestionForm;
use App\Filament\Resources\AuditQuestions\Schemas\AuditQuestionInfolist;
use App\Filament\Resources\AuditQuestions\Tables\AuditQuestionsTable;
use App\Models\AuditQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AuditQuestionResource extends Resource
{
    protected static ?string $recordTitleAttribute = 'question';

    protected static string|UnitEnum|null $navigationGroup = 'Growth Engine';

    protected static ?int $navigationSort = 2;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static ?string $model = AuditQuestion::class;

    public static function form(Schema $schema): Schema
    {
        return AuditQuestionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AuditQuestionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AuditQuestionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            OptionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditQuestions::route('/'),
            'create' => CreateAuditQuestion::route('/create'),
            'view' => ViewAuditQuestion::route('/{record}'),
            'edit' => EditAuditQuestion::route('/{record}/edit'),
        ];
    }
}
