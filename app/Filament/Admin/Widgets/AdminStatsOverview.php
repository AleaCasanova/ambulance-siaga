<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Ambulans;
use App\Models\Donasi;
use App\Models\Pemesanan;
use App\Models\RumahSakit;
use App\Models\Supir;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalOrder = Pemesanan::count();
        $orderSelesai = Pemesanan::where('status', 'selesai')->count();
        $orderMenunggu = Pemesanan::where('status', 'menunggu')->count();

        $totalDonasi = (float) Donasi::whereIn('status', ['settlement', 'success'])->sum('nominal');
        $donasiBerhasil = Donasi::whereIn('status', ['settlement', 'success'])->count();

        $totalAmbulans = Ambulans::count();
        $supirOnline = Supir::where('status_online', true)->count();
        $totalRs = RumahSakit::count();
        $totalUser = User::count();

        $respondedOrders = Pemesanan::whereNotNull('waktu_respon')
            ->whereNotNull('waktu_pesan')
            ->get(['waktu_pesan', 'waktu_respon']);

        $avgMinutes = 0;
        if ($respondedOrders->isNotEmpty()) {
            $totalMinutes = $respondedOrders->sum(fn (Pemesanan $p): int => (int) max(0, $p->waktu_pesan->diffInMinutes($p->waktu_respon)));
            $avgMinutes = (int) round($totalMinutes / $respondedOrders->count());
        }

        return [
            Stat::make('Total Pesanan', (string) $totalOrder)
                ->icon('heroicon-o-phone-arrow-down-left')
                ->description("{$orderSelesai} selesai · {$orderMenunggu} menunggu darurat")
                ->color('primary'),
            Stat::make('Total Dana Donasi', 'Rp ' . number_format($totalDonasi, 0, ',', '.'))
                ->icon('heroicon-o-banknotes')
                ->description("{$donasiBerhasil} donasi terverifikasi")
                ->color('success'),
            Stat::make('Armada & Supir', "{$totalAmbulans} Unit")
                ->icon('heroicon-o-truck')
                ->description("{$supirOnline} supir online · {$totalRs} RS · {$totalUser} user")
                ->color('info'),
            Stat::make('Rata-rata Respon', "{$avgMinutes} Menit")
                ->icon('heroicon-o-clock')
                ->description('Dari panggilan masuk ke penugasan')
                ->color('warning'),
        ];
    }
}
