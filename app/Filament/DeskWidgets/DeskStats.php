<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientRow;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Clients', (string) ClientRow::query()->count())
                ->description('Clientbook records')
                ->color('primary'),
        ];
    }
}
