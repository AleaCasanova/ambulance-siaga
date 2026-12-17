<?php

namespace App\Filament\Admin\Resources\DonasiResource\Widgets;

use App\Models\Donasi;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DonasiStatsWidget extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        $totalDana = (float) Donasi::whereIn('status', ['settlement', 'success'])->sum('nominal');
        $totalBerhasil = Donasi::whereIn('status', ['settlement', 'success'])->count();
        $totalPending = Donasi::where('status', 'pending')->count();
        $totalGagal = Donasi::whereIn('status', ['cancel', 'expire', 'deny', 'failed'])->count();

        return [
            Stat::make('Total Dana Terkumpul', 'Rp ' . number_format($totalDana, 0, ',', '.'))
                ->icon('heroicon-o-banknotes')
                ->description('Akumulasi donasi terverifikasi')
                ->color('success'),
            Stat::make('Transaksi Berhasil', (string) $totalBerhasil)
                ->icon('heroicon-o-check-circle')
                ->description('Settlement / lunas')
                ->color('primary'),
            Stat::make('Menunggu Pembayaran', (string) $totalPending)
                ->icon('heroicon-o-clock')
                ->description('Belum diselesaikan')
                ->color('warning'),
            Stat::make('Gagal / Dibatalkan', (string) $totalGagal)
                ->icon('heroicon-o-x-circle')
                ->description('Cancel, expire, atau deny')
                ->color('danger'),
        ];
    }
}
