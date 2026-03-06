<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsGlassOverview extends BaseWidget
{
    protected static ?int $sort = -2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', '232')
                ->description('420 New')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
                
            Stat::make('Total Agents', '87')
                ->description('31 New')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
                
            Stat::make('Total Categories', '22')
                ->description('2 New')
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),
                
            Stat::make('Total Articles', '18')
                ->description('6 Recent')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning'),
        ];
    }
}
