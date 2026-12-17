<?php

namespace App\Filament\Operator\Widgets;

use App\Filament\Operator\Resources\PemesananResource;
use App\Models\Pemesanan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class OperatorPendingOrdersWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Antrean Pesanan Darurat (Menunggu Dispatch)')
            ->poll('5s')
            ->query(
                Pemesanan::with(['user', 'rumahSakit'])
                    ->where('status', 'menunggu')
                    ->orderByRaw("CASE WHEN prioritas = 'tinggi' THEN 1 WHEN prioritas = 'sedang' THEN 2 WHEN prioritas = 'rendah' THEN 3 ELSE 4 END ASC")
                    ->orderBy('created_at', 'asc')
            )
            ->columns([
                TextColumn::make('kode_order')
                    ->label('Kode Order')
                    ->weight('bold'),
                TextColumn::make('prioritas')
                    ->label('Prioritas')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => strtoupper($state ?: 'TINGGI'))
                    ->color(fn (?string $state): string => match ($state) {
                        'tinggi' => 'danger',
                        'sedang' => 'warning',
                        'rendah' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('nama_pasien')
                    ->label('Pasien')
                    ->weight('bold'),
                TextColumn::make('lokasi_jemput')
                    ->label('Lokasi Jemput')
                    ->limit(40),
                TextColumn::make('tujuan')
                    ->label('RS Rujukan')
                    ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-')
                    ->limit(30),
                TextColumn::make('created_at')
                    ->label('Masuk')
                    ->since(),
            ])
            ->recordActions([
                PemesananResource::makeDispatchAction(),
                PemesananResource::makeCancelAction(),
            ]);
    }
}
