<?php

namespace App\Filament\Resources\AuditOptions\Pages;

use App\Filament\Resources\AuditOptions\AuditOptionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAuditOption extends EditRecord
{
    protected static string $resource = AuditOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
