<?php

namespace App\Filament\Resources\AuditOptions\Pages;

use App\Filament\Resources\AuditOptions\AuditOptionResource;
use App\Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListAuditOptions extends ListRecords
{
    protected static string $resource = AuditOptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
