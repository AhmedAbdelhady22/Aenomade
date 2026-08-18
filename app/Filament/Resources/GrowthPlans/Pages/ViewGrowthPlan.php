<?php

namespace App\Filament\Resources\GrowthPlans\Pages;

use App\Filament\Resources\GrowthPlans\GrowthPlanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewGrowthPlan extends ViewRecord
{
    protected static string $resource = GrowthPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
