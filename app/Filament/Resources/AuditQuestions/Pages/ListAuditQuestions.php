<?php

namespace App\Filament\Resources\AuditQuestions\Pages;

use App\Filament\Resources\AuditQuestions\AuditQuestionResource;
use App\Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListAuditQuestions extends ListRecords
{
    protected static string $resource = AuditQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
