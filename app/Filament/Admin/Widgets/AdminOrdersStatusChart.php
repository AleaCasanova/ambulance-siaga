<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pemesanan;
use Filament\Widgets\ChartWidget;

class AdminOrdersStatusChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $maxHeight = '260px';

    protected ?string $heading = 'Distribusi Status Pesanan';

    protected function getData(): array
    {
        $menunggu = Pemesanan::where('status', 'menunggu')->count();
        $diproses = Pemesanan::whereIn('status', ['menunggu_konfirmasi_supir', 'diproses', 'menuju_lokasi', 'membawa_pasien'])->count();
        $selesai = Pemesanan::where('status', 'selesai')->count();
        $dibatalkan = Pemesanan::where('status', 'dibatalkan')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Status',
                    'data' => [$menunggu, $diproses, $selesai, $dibatalkan],
                    'backgroundColor' => ['#f59e0b', '#0ea5e9', '#10b981', '#ef4444'],
                ],
            ],
            'labels' => ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
