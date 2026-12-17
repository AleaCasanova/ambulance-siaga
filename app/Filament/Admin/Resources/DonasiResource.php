<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DonasiResource\Pages;
use App\Filament\Admin\Resources\DonasiResource\Widgets\DonasiStatsWidget;
use App\Models\Donasi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class DonasiResource extends Resource
{
    protected static ?string $model = Donasi::class;

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?string $slug = 'donasi-operasional';

    protected static string | UnitEnum | null $navigationGroup = 'Keuangan & Laporan';

    protected static ?string $navigationLabel = 'Donasi';

    protected static ?string $modelLabel = 'Donasi';

    protected static ?string $pluralModelLabel = 'Donasi';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-heart';

    protected static ?int $navigationSort = 1;

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['id', 'nama', 'email', 'whatsapp'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Transaksi Donasi')
                ->columns(2)
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Donatur')
                        ->required()
                        ->maxLength(255),
                    Toggle::make('is_anonim')
                        ->label('Sembunyikan Nama (Anonim / Hamba Allah)')
                        ->default(false),
                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->maxLength(255),
                    TextInput::make('whatsapp')
                        ->label('No. WhatsApp')
                        ->tel()
                        ->maxLength(30),
                    TextInput::make('nominal')
                        ->label('Nominal Donasi (Rp)')
                        ->numeric()
                        ->prefix('Rp')
                        ->required()
                        ->minValue(10000),
                    Select::make('status')
                        ->label('Status Pembayaran')
                        ->options([
                            'pending' => 'Pending',
                            'settlement' => 'Settlement (Lunas)',
                            'success' => 'Success (Lunas)',
                            'cancel' => 'Cancel',
                            'expire' => 'Expire',
                            'deny' => 'Deny',
                            'failed' => 'Failed',
                        ])
                        ->default('pending')
                        ->required(),
                    Textarea::make('pesan')
                        ->label('Pesan / Doa Donatur')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Transaksi Donasi')
                ->columns(2)
                ->schema([
                    TextEntry::make('id')
                        ->label('ID Transaksi')
                        ->copyable()
                        ->fontFamily(FontFamily::Mono),
                    TextEntry::make('created_at')
                        ->label('Tanggal & Waktu')
                        ->dateTime('d M Y H:i:s'),
                    TextEntry::make('nama')
                        ->label('Nama Donatur')
                        ->formatStateUsing(fn (Donasi $record): string => $record->is_anonim ? 'Hamba Allah (Anonim)' : ($record->nama ?: 'Anonim')),
                    TextEntry::make('status')
                        ->label('Status Pembayaran')
                        ->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'settlement', 'success' => 'success',
                            'pending' => 'warning',
                            'cancel', 'expire', 'deny', 'failed' => 'danger',
                            default => 'gray',
                        }),
                    TextEntry::make('email')
                        ->label('Email')
                        ->placeholder('-'),
                    TextEntry::make('whatsapp')
                        ->label('No. WhatsApp')
                        ->placeholder('-'),
                    TextEntry::make('nominal')
                        ->label('Nominal Donasi')
                        ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                        ->weight('bold'),
                    TextEntry::make('pesan')
                        ->label('Pesan / Doa Donatur')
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
                TextColumn::make('id')
                    ->label('ID Transaksi')
                    ->limit(8)
                    ->copyable()
                    ->searchable()
                    ->fontFamily(FontFamily::Mono),
                TextColumn::make('created_at')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Donatur')
                    ->formatStateUsing(fn (Donasi $record): string => $record->is_anonim ? 'Hamba Allah (Anonim)' : ($record->nama ?: 'Anonim'))
                    ->description(fn (Donasi $record): ?string => $record->email ?: $record->whatsapp)
                    ->searchable(['nama', 'email', 'whatsapp', 'pesan'])
                    ->weight('bold'),
                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state): string => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'settlement', 'success' => 'success',
                        'pending' => 'warning',
                        'cancel', 'expire', 'deny', 'failed' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('pesan')
                    ->label('Pesan / Doa')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status_group')
                    ->label('Status Pembayaran')
                    ->options([
                        'berhasil' => 'Berhasil (Lunas)',
                        'pending' => 'Menunggu Pembayaran',
                        'gagal' => 'Gagal / Kadaluarsa',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'berhasil' => $query->whereIn('status', ['settlement', 'success']),
                            'pending' => $query->where('status', 'pending'),
                            'gagal' => $query->whereIn('status', ['cancel', 'expire', 'deny', 'failed']),
                            default => $query,
                        };
                    }),
                SelectFilter::make('periode')
                    ->label('Periode Waktu')
                    ->options([
                        'today' => 'Hari Ini',
                        '7days' => '7 Hari Terakhir',
                        '30days' => '30 Hari Terakhir',
                        'this_month' => 'Bulan Ini',
                        'this_year' => 'Tahun Ini',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'today' => $query->whereDate('created_at', today()),
                            '7days' => $query->where('created_at', '>=', now()->subDays(7)),
                            '30days' => $query->where('created_at', '>=', now()->subDays(30)),
                            'this_month' => $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year),
                            'this_year' => $query->whereYear('created_at', now()->year),
                            default => $query,
                        };
                    }),
                Filter::make('rentang_tanggal')
                    ->label('Rentang Tanggal')
                    ->schema([
                        DatePicker::make('dari')->label('Dari Tanggal'),
                        DatePicker::make('sampai')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['sampai'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '<=', $date));
                    }),
                Filter::make('rentang_nominal')
                    ->label('Rentang Nominal')
                    ->schema([
                        TextInput::make('min_nominal')->label('Minimal (Rp)')->numeric(),
                        TextInput::make('max_nominal')->label('Maksimal (Rp)')->numeric(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['min_nominal'] ?? null, fn (Builder $q, $val) => $q->where('nominal', '>=', (float) $val))
                            ->when($data['max_nominal'] ?? null, fn (Builder $q, $val) => $q->where('nominal', '<=', (float) $val));
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('kuitansi')
                    ->label('Kuitansi')
                    ->icon('heroicon-o-document-text')
                    ->color('success')
                    ->url(fn (Donasi $record): string => route('donasi.kuitansi', $record->id), shouldOpenInNewTab: true)
                    ->visible(fn (Donasi $record): bool => in_array($record->status, ['settlement', 'success'], true)),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getWidgets(): array
    {
        return [
            DonasiStatsWidget::class,
        ];
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonasis::route('/'),
            'create' => Pages\CreateDonasi::route('/create'),
            'edit' => Pages\EditDonasi::route('/{record}/edit'),
        ];
    }
}
