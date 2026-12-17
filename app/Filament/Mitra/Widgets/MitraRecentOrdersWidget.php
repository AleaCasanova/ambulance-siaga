<?php

namespace App\Filament\Mitra\Widgets;

use App\Models\Mitra;
use App\Models\Pemesanan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class MitraRecentOrdersWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $mitra = Mitra::resolveForUser(auth()->user());
        $mitraId = $mitra?->id ?? 0;

        return $table
            ->heading('5 Riwayat Misi Terbaru')
            ->query(
                Pemesanan::with(['ambulans', 'supir.user', 'rumahSakit'])
                    ->whereHas('ambulans', fn (Builder $query) => $query->where('mitra_id', $mitraId))
                    ->latest()
                    ->limit(5)
            )
            ->paginated(false)
            ->columns([
                TextColumn::make('kode_order')
                    ->label('Kode Order')
                    ->weight('bold'),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i'),
                TextColumn::make('nama_pasien')
                    ->label('Pasien'),
                TextColumn::make('ambulans.kode_ambulans')
                    ->label('Armada')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-'),
                TextColumn::make('supir.user.name')
                    ->label('Pengemudi')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'selesai' => 'success',
                        'menunggu', 'menunggu_konfirmasi_supir' => 'warning',
                        'diproses', 'menuju_lokasi', 'membawa_pasien' => 'info',
                        'dibatalkan' => 'danger',
                        default => 'gray',
                    }),
            ]);
    }
}
