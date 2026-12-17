<?php

namespace App\Filament\Mitra\Resources;

use App\Filament\Mitra\Resources\OrderResource\Pages;
use App\Models\Mitra;
use App\Models\Pemesanan;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class OrderResource extends Resource
{
    protected static ?string $model = Pemesanan::class;

    protected static ?string $slug = 'riwayat-pesanan';

    protected static string | UnitEnum | null $navigationGroup = 'Operasional Mitra';

    protected static ?string $navigationLabel = 'Riwayat Pesanan';

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Riwayat Pesanan';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?int $navigationSort = 3;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $mitra = Mitra::resolveForUser(auth()->user());
        $mitraId = $mitra?->id ?? 0;

        return parent::getEloquentQuery()
            ->with(['user', 'ambulans', 'supir.user', 'rumahSakit', 'rating'])
            ->whereHas('ambulans', fn (Builder $query) => $query->where('mitra_id', $mitraId));
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Misi & Pasien')
                ->columns(3)
                ->schema([
                    TextEntry::make('kode_order')
                        ->label('Kode Order')
                        ->weight('bold'),
                    TextEntry::make('status')
                        ->label('Status Misi')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'selesai' => 'success',
                            'menunggu', 'menunggu_konfirmasi_supir' => 'warning',
                            'diproses', 'menuju_lokasi', 'membawa_pasien' => 'info',
                            'dibatalkan' => 'danger',
                            default => 'gray',
                        }),
                    TextEntry::make('waktu_pesan')
                        ->label('Waktu Panggilan')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                    TextEntry::make('nama_pasien')
                        ->label('Nama Pasien')
                        ->weight('bold'),
                    TextEntry::make('nik_pasien')
                        ->label('NIK Pasien')
                        ->placeholder('-'),
                    TextEntry::make('usia_pasien')
                        ->label('Usia / Pendamping')
                        ->state(fn (Pemesanan $record): string => ($record->usia_pasien ?: '-') . ' • ' . ($record->jumlah_pendamping ?: 1) . ' Org'),
                    TextEntry::make('no_hp_kontak')
                        ->label('No. HP Kontak')
                        ->placeholder('-'),
                    TextEntry::make('nama_pendamping')
                        ->label('Pemohon / Pendamping')
                        ->state(fn (Pemesanan $record): string => $record->nama_pendamping ? "{$record->nama_pendamping} (" . ($record->hubungan_pendamping ?: 'Pendamping') . ')' : '-'),
                    TextEntry::make('kelengkapan_dokumen')
                        ->label('Kelengkapan Dokumen')
                        ->badge()
                        ->state(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'Belum Lengkap' : 'KTP & KK Lengkap')
                        ->color(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'warning' : 'success'),
                    TextEntry::make('ambulans.kode_ambulans')
                        ->label('Armada Ditugaskan')
                        ->badge()
                        ->color('primary')
                        ->placeholder('-'),
                    TextEntry::make('supir.user.name')
                        ->label('Pengemudi / Supir')
                        ->placeholder('-'),
                    TextEntry::make('lokasi_jemput')
                        ->label('Lokasi Penjemputan')
                        ->placeholder('-'),
                    TextEntry::make('tujuan')
                        ->label('RS Rujukan / Tujuan')
                        ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-'),
                    TextEntry::make('waktu_selesai')
                        ->label('Waktu Selesai')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                    TextEntry::make('kondisi_pasien')
                        ->label('Kondisi Pasien')
                        ->placeholder('-')
                        ->columnSpanFull(),
                    TextEntry::make('catatan_tambahan')
                        ->label('Catatan Tambahan')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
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
                    ->label('Pengemudi')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('lokasi_jemput')
                    ->label('Lokasi Jemput')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-')
                    ->limit(35),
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
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'menunggu_konfirmasi_supir' => 'Menunggu Konfirmasi Supir',
                        'diproses' => 'Diproses',
                        'menuju_lokasi' => 'Menuju Lokasi',
                        'membawa_pasien' => 'Membawa Pasien',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
        ];
    }
}
