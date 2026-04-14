<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Ticket;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $recordTitleAttribute = 'ticket_number';

    public static function getGloballySearchableAttributes(): array
    {
        return ['ticket_number', 'subject', 'requester_name', 'requester_email'];
    }

    protected static \UnitEnum | string | null $navigationGroup = 'Tickets';
    
    protected static ?string $navigationLabel = 'Semua Pengaduan';

    protected static \BackedEnum | string | null $navigationIcon = 'heroicon-o-ticket';
    
    protected static ?string $slug = 'tickets';

    public static function canCreate(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public static function getNavigationItems(): array
    {
        $user = auth()->user();
        $items = [];

        // All users see 'Laporan Baru'
        $items[] = \Filament\Navigation\NavigationItem::make('Laporan Baru')
            ->group('Tickets')
            ->icon('heroicon-o-exclamation-circle')
            ->url(static::getUrl('index', ['activeTab' => 'open']))
            ->badge(static::getEloquentQuery()->where('status', 'open')->count())
            ->isActiveWhen(fn () => request()->get('activeTab') === 'open')
            ->sort(1);

        // All users see 'Balasan Pengadu'
        $items[] = \Filament\Navigation\NavigationItem::make('Balasan Pengadu')
            ->group('Tickets')
            ->icon('heroicon-o-arrow-path')
            ->url(static::getUrl('index', ['activeTab' => 'customer-reply']))
            ->badge(static::getEloquentQuery()->where('status', 'customer-reply')->count())
            ->isActiveWhen(fn () => request()->get('activeTab') === 'customer-reply')
            ->sort(2);

        // Only Admins see everything else
        if ($user?->isAdmin()) {
            $items[] = \Filament\Navigation\NavigationItem::make('Semua Pengaduan')
                ->group('Tickets')
                ->icon('heroicon-o-ticket')
                ->activeIcon('heroicon-s-ticket')
                ->url(static::getUrl('index'))
                ->isActiveWhen(fn () => request()->routeIs('filament.admin.resources.tickets.index') && !request()->has('activeTab'))
                ->sort(0);

            $items[] = \Filament\Navigation\NavigationItem::make('Sudah Dijawab')
                ->group('Tickets')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->url(static::getUrl('index', ['activeTab' => 'answered']))
                ->badge(static::getEloquentQuery()->where('status', 'answered')->count())
                ->isActiveWhen(fn () => request()->get('activeTab') === 'answered')
                ->sort(4);

            $items[] = \Filament\Navigation\NavigationItem::make('Selesai')
                ->group('Tickets')
                ->icon('heroicon-o-check-circle')
                ->url(static::getUrl('index', ['activeTab' => 'closed']))
                ->badge(static::getEloquentQuery()->where('status', 'closed')->count())
                ->isActiveWhen(fn () => request()->get('activeTab') === 'closed')
                ->sort(5);
        }

        return $items;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Schemas\Components\Section::make('Ticket Info')
                    ->schema([
                        Forms\Components\TextInput::make('ticket_number')
                            ->required()
                            ->readOnly()
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->options([
                                'open' => 'Open',
                                'answered' => 'Answered',
                                'customer-reply' => 'Customer Reply',
                                'closed' => 'Closed',
                            ])
                            ->required()
                            ->default('open'),
                        Forms\Components\Select::make('priority')
                            ->options([
                                'low' => 'Low',
                                'medium' => 'Medium',
                                'high' => 'High',
                                'urgent' => 'Urgent',
                            ])
                            ->required()
                            ->default('medium'),
                        Forms\Components\Select::make('category_id')
                            ->relationship('category', 'name', fn (Builder $query) => $query->where('type', 'ticket'))
                            ->searchable()
                            ->preload(),
                    ])->columns(2),

                \Filament\Schemas\Components\Section::make('Requester Details')
                    ->schema([
                        Forms\Components\TextInput::make('requester_name')
                            ->required()
                            ->readOnly()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('requester_email')
                            ->email()
                            ->readOnly()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('requester_whatsapp')
                            ->readOnly()
                            ->required()
                            ->maxLength(255),
                    ])->columns(3),

                \Filament\Schemas\Components\Section::make('Issue Description')
                    ->schema([
                        Forms\Components\TextInput::make('subject')
                            ->required()
                            ->readOnly()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->readOnly()
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\DateTimePicker::make('resolved_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('requester_name')
                    ->label('Name')
                    ->description(fn (Ticket $record): string => $record->requester_email ?? '')
                    ->searchable(['requester_name', 'requester_email'])
                    ->sortable()
                    ->weight('medium')
                    ->icon('heroicon-m-user-circle')
                    ->iconColor('gray'),
                    
                Tables\Columns\TextColumn::make('requester_whatsapp')
                    ->label('Phone number')
                    ->searchable()
                    ->color('info'),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date created')
                    ->date('M d, Y')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->icon('heroicon-m-squares-2x2')
                    ->color('gray')
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('status')
                    ->label('Tags')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'open' => 'Laporan Baru',
                        'answered' => 'Sudah Dijawab',
                        'customer-reply' => 'Ada Balasan Pengadu',
                        'closed' => 'Selesai',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'danger',
                        'answered' => 'info',
                        'customer-reply' => 'warning',
                        'closed' => 'success',
                        default => 'gray',
                    }),
                    
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Latest update')
                    ->formatStateUsing(fn ($state) => \Carbon\Carbon::parse($state)->diffForHumans())
                    ->sortable()
                    ->color('gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordClasses(fn (Ticket $record) => 'transition-all hover:bg-gray-50')
            ->striped(false)
            ->filters([
                //
            ])
            ->actions([
                \Filament\Actions\Action::make('detail')
                    ->label('Tanggapi')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('primary')
                    ->url(fn (Ticket $record): string => static::getUrl('detail', ['record' => $record])),
            ])
            ->bulkActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->isAdmin()),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'detail' => Pages\TicketDetail::route('/{record}/detail'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
