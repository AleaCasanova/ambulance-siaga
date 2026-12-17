<?php

namespace App\Filament\Operator\Widgets;

use App\Models\Ambulans;
use App\Models\Pemesanan;
use App\Models\Supir;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperatorStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $menunggu = Pemesanan::where('status', 'menunggu')->count();
        $aktif = Pemesanan::whereIn('status', [
            'menunggu_konfirmasi_supir',
            'diproses',
            'menuju_lokasi',
            'membawa_pasien',
        ])->count();
        $ambTersedia = Ambulans::where('status', 'Tersedia')->count();
        $supirOnline = Supir::where('status_online', true)->count();

        return [
            Stat::make('Pesanan Menunggu', (string) $menunggu)
                ->icon('heroicon-o-exclamation-triangle')
                ->description('Butuh dispatch armada segera')
                ->color($menunggu > 0 ? 'danger' : 'success'),
            Stat::make('Misi Sedang Berjalan', (string) $aktif)
                ->icon('heroicon-o-arrow-path')
                ->description('Armada aktif menuju lokasi / RS')
                ->color('info'),
            Stat::make('Armada Tersedia', (string) $ambTersedia)
                ->icon('heroicon-o-truck')
                ->description('Unit siap diberangkatkan')
                ->color('primary'),
            Stat::make('Supir Siaga (Online)', (string) $supirOnline)
                ->icon('heroicon-o-user-group')
                ->description('Pengemudi aktif siap ditugaskan')
                ->color('success'),
        ];
    }
}
