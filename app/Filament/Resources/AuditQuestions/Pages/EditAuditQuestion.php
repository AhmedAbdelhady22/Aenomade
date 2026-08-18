<?php

namespace App\Filament\Resources\AuditQuestions\Pages;

use App\Filament\Resources\AuditQuestions\AuditQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAuditQuestion extends EditRecord
{
    protected static string $resource = AuditQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
