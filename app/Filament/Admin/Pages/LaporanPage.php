<?php

namespace App\Filament\Admin\Pages;

use App\Models\Pemesanan;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LaporanPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $slug = 'laporan-operasional';

    protected static string | UnitEnum | null $navigationGroup = 'Keuangan & Laporan';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Laporan Operasional';

    protected static ?string $title = 'Laporan Operasional';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.admin.pages.laporan';

    public string $startDate = '';

    public string $endDate = '';

    public string $statusFilter = '';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function updatedStartDate(): void
    {
        $this->resetTable();
    }

    public function updatedEndDate(): void
    {
        $this->resetTable();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetTable();
    }

    public function getFilteredBaseQuery(): Builder
    {
        $query = Pemesanan::with(['user', 'supir.user', 'ambulans', 'rumahSakit', 'rating'])
            ->orderBy('created_at', 'desc');

        if ($this->startDate && $this->endDate) {
            $query->whereDate('created_at', '>=', $this->startDate)
                ->whereDate('created_at', '<=', $this->endDate);
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        return $query;
    }

    /**
     * @return array<string, mixed>
     */
    public function getRekap(): array
    {
        $allData = $this->getFilteredBaseQuery()->get();

        $totalOrders = $allData->count();
        $selesaiOrders = $allData->where('status', 'selesai')->count();
        $batalOrders = $allData->where('status', 'dibatalkan')->count();
        $successRate = $totalOrders > 0 ? round(($selesaiOrders / $totalOrders) * 100) : 0;

        $validResponses = $allData->filter(fn (Pemesanan $row): bool => $row->waktu_respon && ($row->waktu_pesan || $row->created_at));

        $avgResponseMinutes = 0;
        if ($validResponses->count() > 0) {
            $totalMinutes = $validResponses->sum(function (Pemesanan $row): int {
                $start = $row->waktu_pesan ?? $row->created_at;

                return (int) max(1, $row->waktu_respon->diffInMinutes($start));
            });
            $avgResponseMinutes = (int) round($totalMinutes / $validResponses->count());
        }

        $ratings = $allData->pluck('rating.skor')->filter();
        $avgRating = $ratings->count() > 0 ? round($ratings->avg(), 1) : null;
        $totalRatingCount = $ratings->count();

        $daruratCount = $allData->filter(function (Pemesanan $row): bool {
            $keperluan = strtolower($row->keperluan_penggunaan ?? '');
            $prioritas = strtolower($row->prioritas ?? '');

            return str_contains($keperluan, 'darurat')
                || str_contains($keperluan, 'emergency')
                || str_contains($prioritas, 'darurat')
                || str_contains($prioritas, 'tinggi');
        })->count();

        $topRs = $allData->map(fn (Pemesanan $row) => $row->rumahSakit?->nama ?? $row->tujuan_lokasi)
            ->filter()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->first() ?? '-';

        $topAmbulans = $allData->map(fn (Pemesanan $row) => $row->ambulans?->kode_ambulans)
            ->filter()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->first() ?? '-';

        return [
            'total' => $totalOrders,
            'selesai' => $selesaiOrders,
            'batal' => $batalOrders,
            'success_rate' => $successRate,
            'avg_response' => $avgResponseMinutes,
            'avg_rating' => $avgRating,
            'rating_count' => $totalRatingCount,
            'darurat_count' => $daruratCount,
            'non_darurat_count' => $totalOrders - $daruratCount,
            'top_rs' => $topRs,
            'top_ambulans' => $topAmbulans,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportPdf')
                ->label('Ekspor PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->url(fn (): string => route('admin.laporan.export.pdf', [
                    'start' => $this->startDate,
                    'end' => $this->endDate,
                    'status' => $this->statusFilter,
                ]), shouldOpenInNewTab: true),
            Action::make('exportExcel')
                ->label('Ekspor Excel (.xlsx)')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->url(fn (): string => route('admin.laporan.export.excel', [
                    'start' => $this->startDate,
                    'end' => $this->endDate,
                    'status' => $this->statusFilter,
                ]), shouldOpenInNewTab: true),
            Action::make('resetFilter')
                ->label('Reset Filter')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $this->startDate = now()->startOfMonth()->format('Y-m-d');
                    $this->endDate = now()->format('Y-m-d');
                    $this->statusFilter = '';
                    $this->resetTable();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => $this->getFilteredBaseQuery())
            ->columns([
                TextColumn::make('kode_order')
                    ->label('Kode Order')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('nama_pasien')
                    ->label('Pasien')
                    ->searchable(),
                TextColumn::make('ambulans.kode_ambulans')
                    ->label('Armada')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-'),
                TextColumn::make('supir.user.name')
                    ->label('Supir')
                    ->placeholder('-'),
                TextColumn::make('tujuan')
                    ->label('Tujuan / RS Rujukan')
                    ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-')
                    ->limit(35),
                TextColumn::make('rating.skor')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state): string => $state ? "★ {$state}/5" : '-')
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
            ])
            ->recordActions([
                Action::make('ubahStatus')
                    ->label('Ubah Status')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesanan')
                            ->options([
                                'menunggu' => 'Menunggu',
                                'menunggu_konfirmasi_supir' => 'Menunggu Konfirmasi Supir',
                                'diproses' => 'Diproses',
                                'menuju_lokasi' => 'Menuju Lokasi',
                                'membawa_pasien' => 'Membawa Pasien',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ])
                            ->required(),
                    ])
                    ->fillForm(fn (Pemesanan $record): array => ['status' => $record->status])
                    ->action(function (Pemesanan $record, array $data): void {
                        $record->update(['status' => $data['status']]);

                        Notification::make()
                            ->title('Status laporan pesanan berhasil diperbarui.')
                            ->success()
                            ->send();
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
