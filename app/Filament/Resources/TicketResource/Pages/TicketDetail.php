<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\Reply;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions;
use Filament\Notifications\Notification;

class TicketDetail extends EditRecord
{
    protected static string $resource = TicketResource::class;

    protected static ?string $title = 'Detail & Percakapan Tiket';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('assignToMe')
                ->label('Ambil Tiket Ini')
                ->icon('heroicon-o-user-plus')
                ->color('info')
                ->hidden(fn ($record) => $record->assigned_to === auth()->id())
                ->action(function ($record) {
                    $record->update(['assigned_to' => auth()->id()]);
                    Notification::make()->title('Anda kini menangani tiket ini')->success()->send();
                }),
            Actions\Action::make('closeTicket')
                ->label('Tutup Tiket')
                ->icon('heroicon-o-check-badge')
                ->color('danger')
                ->requiresConfirmation()
                ->hidden(fn ($record) => $record->status === 'closed')
                ->action(function ($record) {
                    $record->update(['status' => 'closed', 'resolved_at' => now()]);
                    Notification::make()->title('Tiket telah ditandai sebagai Selesai')->success()->send();
                }),
            Actions\Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->url(TicketResource::getUrl('index')),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                \Filament\Schemas\Components\Section::make('Informasi Dasar')
                    ->description('Detail pengadu dan subjek laporan')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('ticket_number')
                            ->label('Nomor Tiket')
                            ->content(fn ($record) => $record->ticket_number),
                        \Filament\Forms\Components\Placeholder::make('requester_name')
                            ->label('Nama Pengadu')
                            ->content(fn ($record) => $record->requester_name),
                        \Filament\Forms\Components\Placeholder::make('status')
                            ->label('Status')
                            ->content(fn ($record) => strtoupper($record->status)),
                    ])->columns(3),

                \Filament\Schemas\Components\Section::make('Riwayat Percakapan')
                    ->schema([
                        \Filament\Forms\Components\ViewField::make('replies')
                            ->view('filament.resources.tickets.view-chat')
                            ->columnSpanFull(),
                    ]),

                \Filament\Schemas\Components\Section::make('Balas Pengadu')
                    ->schema([
                        Textarea::make('new_reply')
                            ->label('Pesan')
                            ->placeholder('Tulis jawaban atau catatan internal di sini...')
                            ->rows(3),
                        \Filament\Forms\Components\Toggle::make('is_internal')
                            ->label('Catatan Internal (Hanya dilihat Staff)')
                            ->default(false)
                            ->onColor('warning'),
                    ])
                    ->footerActions([
                        \Filament\Actions\Action::make('submitReply')
                            ->label('Kirim Jawaban')
                            ->color('primary')
                            ->action(function (array $data, $record) {
                                if (empty($data['new_reply'])) {
                                    Notification::make()
                                        ->title('Pesan tidak boleh kosong')
                                        ->danger()
                                        ->send();
                                    return;
                                }

                                Reply::create([
                                    'ticket_id' => $record->id,
                                    'user_id' => auth()->id(),
                                    'is_staff_reply' => true,
                                    'is_internal' => $data['is_internal'] ?? false,
                                    'message' => $data['new_reply'],
                                ]);

                                if (!($data['is_internal'] ?? false)) {
                                    $record->update(['status' => 'answered']);
                                }

                                Notification::make()
                                    ->title('Jawaban berhasil dikirim')
                                    ->success()
                                    ->send();

                                $this->fillForm();
                            }),
                    ]),
            ]);
    }
}
