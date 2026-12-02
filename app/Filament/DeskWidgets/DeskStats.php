<?php

namespace App\Filament\DeskWidgets;

use App\Models\Dose;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Doses', (string) Dose::query()->count())
                ->description('Doselog records')
                ->color('primary'),
        ];
    }
}
