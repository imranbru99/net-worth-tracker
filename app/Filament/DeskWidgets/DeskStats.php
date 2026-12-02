<?php

namespace App\Filament\DeskWidgets;

use App\Models\WorthSnap;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Worth', (string) WorthSnap::query()->count())
                ->description('Worthline records')
                ->color('primary'),
        ];
    }
}
