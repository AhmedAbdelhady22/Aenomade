<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\CreateAction;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
