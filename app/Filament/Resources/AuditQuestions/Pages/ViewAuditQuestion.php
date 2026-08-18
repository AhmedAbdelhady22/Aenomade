<?php

namespace App\Filament\Resources\AuditQuestions\Pages;

use App\Filament\Resources\AuditQuestions\AuditQuestionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAuditQuestion extends ViewRecord
{
    protected static string $resource = AuditQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
