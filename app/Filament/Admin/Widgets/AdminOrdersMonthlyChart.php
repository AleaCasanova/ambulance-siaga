<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pemesanan;
use Filament\Widgets\ChartWidget;

class AdminOrdersMonthlyChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $maxHeight = '260px';

    protected ?string $heading = 'Tren Pemesanan (6 Bulan Terakhir)';

    protected function getData(): array
    {
        $labels = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $labels[] = $monthDate->translatedFormat('M Y');
            $counts[] = Pemesanan::whereYear('created_at', $monthDate->year)
                ->whereMonth('created_at', $monthDate->month)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pesanan',
                    'data' => $counts,
                    'backgroundColor' => '#0891b2',
                    'borderColor' => '#0e7490',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
