<?php

namespace App\Filament\Widgets;

use App\Services\Admin\GrowthDashboardService;
use Filament\Widgets\Widget;

class GrowthFunnel extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.growth-funnel';

    /**
     * @return array{steps: list<array{label: string, value: int|null, hint: string|null}>}
     */
    protected function getViewData(): array
    {
        return [
            'steps' => app(GrowthDashboardService::class)->funnel(),
        ];
    }
}
