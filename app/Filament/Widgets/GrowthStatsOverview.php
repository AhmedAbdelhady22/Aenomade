<?php

namespace App\Filament\Widgets;

use App\Services\Admin\GrowthDashboardService;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class GrowthStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $stats = app(GrowthDashboardService::class)->stats();

        return [
            Stat::make('New leads', (string) $stats['new_leads'])
                ->description('Status: new'),
            Stat::make('Audits completed', (string) $stats['audits_completed'])
                ->description('Completed or captured'),
            Stat::make('Average score', $stats['average_score'] !== null
                ? number_format((float) $stats['average_score'], 1).'/100'
                : '—')
                ->description('Across completed audits'),
            Stat::make('Plans generated', (string) $stats['plans_generated'])
                ->description('Generated or submitted'),
        ];
    }
}
