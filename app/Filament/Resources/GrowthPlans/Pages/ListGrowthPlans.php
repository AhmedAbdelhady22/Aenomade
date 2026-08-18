<?php

namespace App\Filament\Resources\GrowthPlans\Pages;

use App\Filament\Resources\GrowthPlans\GrowthPlanResource;
use App\Filament\Resources\Pages\ListRecords;
use Filament\Actions\CreateAction;

class ListGrowthPlans extends ListRecords
{
    protected static string $resource = GrowthPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
