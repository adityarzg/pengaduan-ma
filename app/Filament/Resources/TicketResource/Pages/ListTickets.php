<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

class ListTickets extends ListRecords
{
    #[Url]
    public ?string $activeTab = null;

    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $user = auth()->user();
        
        $tabs = [
            'open' => Tab::make('Laporan Baru')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'open'))
                ->badge(TicketResource::getEloquentQuery()->where('status', 'open')->count()),
            'customer-reply' => Tab::make('Balasan Pengadu')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'customer-reply'))
                ->badge(TicketResource::getEloquentQuery()->where('status', 'customer-reply')->count()),
        ];

        if ($user?->isAdmin()) {
            return array_merge([
                'all' => Tab::make('Semua Pengaduan'),
            ], $tabs, [
                'answered' => Tab::make('Sudah Dijawab')
                    ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'answered'))
                    ->badge(TicketResource::getEloquentQuery()->where('status', 'answered')->count()),
                'closed' => Tab::make('Selesai')
                    ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'closed'))
                    ->badge(TicketResource::getEloquentQuery()->where('status', 'closed')->count()),
            ]);
        }

        return $tabs;
    }
}
