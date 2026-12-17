<?php

namespace App\Filament\Admin\Resources\DonasiResource\Pages;

use App\Filament\Admin\Resources\DonasiResource;
use App\Filament\Admin\Resources\DonasiResource\Widgets\DonasiStatsWidget;
use App\Models\Donasi;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListDonasis extends ListRecords
{
    protected static string $resource = DonasiResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            DonasiStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Ekspor CSV')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action('exportCsv'),
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $pendingCount = Donasi::where('status', 'pending')->count();

        return [
            'semua' => Tab::make('Semua'),
            'berhasil' => Tab::make('Berhasil')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ['settlement', 'success'])),
            'pending' => Tab::make('Pending')
                ->badge($pendingCount > 0 ? $pendingCount : null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'pending')),
            'gagal' => Tab::make('Gagal / Kadaluarsa')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', ['cancel', 'expire', 'deny', 'failed'])),
        ];
    }

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'transaksi_donasi_' . date('Y-m-d_His') . '.csv';

        $query = ($this->getFilteredSortedTableQuery() ?? Donasi::query()->orderBy('created_at', 'desc'));

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal & Waktu',
                'Nama Donatur',
                'Anonim',
                'Email',
                'WhatsApp',
                'Nominal (IDR)',
                'Status',
                'Pesan / Doa',
            ]);

            $query->chunk(200, function ($donasis) use ($handle): void {
                foreach ($donasis as $d) {
                    fputcsv($handle, [
                        $d->id,
                        $d->created_at ? $d->created_at->format('Y-m-d H:i:s') : '-',
                        $d->is_anonim ? 'Hamba Allah (Anonim)' : ($d->nama ?: 'Anonim'),
                        $d->is_anonim ? 'Ya' : 'Tidak',
                        $d->email ?: '-',
                        $d->whatsapp ?: '-',
                        $d->nominal,
                        $d->status,
                        $d->pesan ?: '-',
                    ]);
                }
            });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }
}
