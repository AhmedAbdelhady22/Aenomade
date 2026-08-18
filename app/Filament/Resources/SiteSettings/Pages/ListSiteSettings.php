<?php

namespace App\Filament\Resources\SiteSettings\Pages;

use App\Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use Filament\Actions\CreateAction;

class ListSiteSettings extends ListRecords
{
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
