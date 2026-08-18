<?php

namespace App\Filament\Resources\AuditQuestions\Pages;

use App\Filament\Resources\AuditQuestions\AuditQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAuditQuestion extends CreateRecord
{
    protected static string $resource = AuditQuestionResource::class;
}
