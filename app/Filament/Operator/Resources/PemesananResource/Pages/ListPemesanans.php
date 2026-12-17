<?php

namespace App\Filament\Operator\Resources\PemesananResource\Pages;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\Pemesanan;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPemesanans extends ListRecords
{
    protected static string $resource = PemesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Buat Pesanan Hotline'),
        ];
    }

    public function getTabs(): array
    {
        $waitingCount = Pemesanan::where('status', 'menunggu')->count();
        $incompleteCount = Pemesanan::incompleteData()->count();

        return [
            'semua' => Tab::make('Semua'),
            'menunggu' => Tab::make('Menunggu Dispatch')
                ->badge($waitingCount > 0 ? $waitingCount : null)
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'menunggu')),
            'aktif' => Tab::make('Misi Berjalan')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', [
                    'menunggu_konfirmasi_supir',
                    'diproses',
                    'menuju_lokasi',
                    'membawa_pasien',
                ])),
            'belum_lengkap' => Tab::make('Data Belum Lengkap')
                ->badge($incompleteCount > 0 ? $incompleteCount : null)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->incompleteData()),
            'selesai' => Tab::make('Selesai')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'selesai')),
            'dibatalkan' => Tab::make('Dibatalkan')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', 'dibatalkan')),
        ];
    }
}
