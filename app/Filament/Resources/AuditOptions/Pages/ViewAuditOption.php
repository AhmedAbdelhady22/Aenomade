<?php

namespace App\Filament\Resources\AuditOptions\Pages;

use App\Filament\Resources\AuditOptions\AuditOptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAuditOption extends ViewRecord
{
    protected static string $resource = AuditOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
