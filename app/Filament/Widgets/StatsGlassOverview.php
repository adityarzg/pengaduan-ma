<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsGlassOverview extends BaseWidget
{
    protected static ?int $sort = -2;

    protected function getStats(): array
    {
        return [
            Stat::make('Laporan Baru (Open)', Ticket::where('status', 'open')->count())
                ->description('Tiket yang menunggu respon')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger')
                ->chart([7, 10, 8, 15, 12, 18, 20]),
                
            Stat::make('Ada Balasan Pengadu', Ticket::where('status', 'customer-reply')->count())
                ->description('Menunggu balasan agen')
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('warning')
                ->chart([2, 5, 3, 7, 4, 8, 6]),
                
            Stat::make('Sudah Dijawab', Ticket::where('status', 'answered')->count())
                ->description('Tiket dalam proses/tindak lanjut')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('info')
                ->chart([15, 12, 18, 20, 16, 25, 22]),
                
            Stat::make('Selesai (Closed)', Ticket::where('status', 'closed')->count())
                ->description('Tiket yang telah diselesaikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success')
                ->chart([20, 25, 30, 28, 35, 40, 45]),
        ];
    }
}
