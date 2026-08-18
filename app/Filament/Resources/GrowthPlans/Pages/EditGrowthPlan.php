<?php

namespace App\Filament\Resources\GrowthPlans\Pages;

use App\Filament\Resources\GrowthPlans\GrowthPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditGrowthPlan extends EditRecord
{
    protected static string $resource = GrowthPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
