<?php

namespace App\Filament\Mitra\Widgets;

use App\Models\Ambulans;
use App\Models\Mitra;
use App\Models\Pemesanan;
use App\Models\Supir;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MitraStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $mitra = Mitra::resolveForUser(auth()->user());
        $mitraId = $mitra?->id ?? 0;

        $totalAmbulans = Ambulans::where('mitra_id', $mitraId)->count();
        $tersedia = Ambulans::where('mitra_id', $mitraId)->where('status', 'Tersedia')->count();
        $bertugas = Ambulans::where('mitra_id', $mitraId)->where('status', 'Ditugaskan')->count();
        $perawatan = Ambulans::where('mitra_id', $mitraId)->where('status', 'Perawatan')->count();

        $totalSupir = Supir::where('mitra_id', $mitraId)->count();
        $supirOnline = Supir::where('mitra_id', $mitraId)->where('status_online', true)->count();

        $totalMisi = Pemesanan::whereHas('ambulans', fn ($q) => $q->where('mitra_id', $mitraId))
            ->where('status', 'selesai')
            ->count();

        $misiBulanIni = Pemesanan::whereHas('ambulans', fn ($q) => $q->where('mitra_id', $mitraId))
            ->where('status', 'selesai')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            Stat::make('Total Armada Mitra', (string) $totalAmbulans)
                ->icon('heroicon-o-truck')
                ->description("{$tersedia} siap · {$bertugas} bertugas · {$perawatan} service")
                ->color('primary'),
            Stat::make('Pengemudi Mitra', (string) $totalSupir)
                ->icon('heroicon-o-user-group')
                ->description("{$supirOnline} supir online siaga")
                ->color('success'),
            Stat::make('Misi Selesai', (string) $totalMisi)
                ->icon('heroicon-o-check-badge')
                ->description("{$misiBulanIni} misi sukses bulan ini")
                ->color('info'),
        ];
    }
}
