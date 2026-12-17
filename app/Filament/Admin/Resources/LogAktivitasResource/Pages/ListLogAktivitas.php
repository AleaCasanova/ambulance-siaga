<?php

namespace App\Filament\Admin\Resources\LogAktivitasResource\Pages;

use App\Filament\Admin\Resources\LogAktivitasResource;
use App\Models\LogAktivitas;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListLogAktivitas extends ListRecords
{
    protected static string $resource = LogAktivitasResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clearAllLogs')
                ->label('Bersihkan Semua Log')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Bersihkan Seluruh Log Aktivitas?')
                ->modalDescription('Semua catatan audit log akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.')
                ->action(function (): void {
                    LogAktivitas::truncate();

                    Notification::make()
                        ->title('Seluruh riwayat log aktivitas berhasil dibersihkan.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
