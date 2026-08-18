<?php

namespace App\Filament\Resources\ScoringRules\Pages;

use App\Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\ScoringRules\ScoringRuleResource;
use Filament\Actions\CreateAction;

class ListScoringRules extends ListRecords
{
    protected static string $resource = ScoringRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
