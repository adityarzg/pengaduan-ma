<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;

class Dashboard extends \Filament\Pages\Dashboard
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('buatTiket')
                ->label('Buat Tiket Baru')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->url(fn (): string => \App\Filament\Resources\TicketResource::getUrl('create')),
        ];
    }
}
