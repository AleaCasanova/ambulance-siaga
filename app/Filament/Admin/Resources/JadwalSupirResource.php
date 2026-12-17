<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JadwalSupirResource\Pages;
use App\Models\Ambulans;
use App\Models\JadwalSupir;
use App\Models\Supir;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class JadwalSupirResource extends Resource
{
    protected static ?string $model = JadwalSupir::class;

    protected static ?string $slug = 'jadwal-supir';

    protected static string | UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Jadwal Supir';

    protected static ?string $modelLabel = 'Jadwal Supir';

    protected static ?string $pluralModelLabel = 'Jadwal Supir';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Penugasan Shift Dinas Supir')
                ->columns(2)
                ->schema([
                    Select::make('supir_id')
                        ->label('Pengemudi / Supir')
                        ->options(fn (): array => Supir::with('user')->get()->mapWithKeys(function (Supir $supir): array {
                            $label = $supir->user?->name ?? 'Supir #' . $supir->id;
                            if ($supir->plat_nomor) {
                                $label .= " ({$supir->plat_nomor})";
                            }

                            return [$supir->id => $label];
                        })->all())
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('ambulans_id')
                        ->label('Armada Ambulans')
                        ->options(fn (): array => Ambulans::orderBy('kode_ambulans')->get()->mapWithKeys(fn (Ambulans $ambulans): array => [
                            $ambulans->id => "{$ambulans->kode_ambulans} — {$ambulans->plat_nomor}",
                        ])->all())
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('hari')
                        ->label('Hari Piket')
                        ->options([
                            'Senin' => 'Senin',
                            'Selasa' => 'Selasa',
                            'Rabu' => 'Rabu',
                            'Kamis' => 'Kamis',
                            'Jumat' => 'Jumat',
                            'Sabtu' => 'Sabtu',
                            'Minggu' => 'Minggu',
                            'Setiap Hari' => 'Setiap Hari',
                        ])
                        ->default('Senin')
                        ->required(),
                    Select::make('status')
                        ->label('Status Shift')
                        ->options([
                            'Aktif' => 'Aktif',
                            'Libur' => 'Libur',
                            'Cuti' => 'Cuti',
                        ])
                        ->default('Aktif')
                        ->required(),
                    TimePicker::make('jam_mulai')
                        ->label('Jam Mulai')
                        ->seconds(false)
                        ->default('08:00')
                        ->required(),
                    TimePicker::make('jam_selesai')
                        ->label('Jam Selesai')
                        ->seconds(false)
                        ->default('16:00')
                        ->required(),
                ]),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['supir.user', 'ambulans']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('supir.user.name')
                    ->label('Nama Supir')
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('ambulans.kode_ambulans')
                    ->label('Kode Armada')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('ambulans.plat_nomor')
                    ->label('Plat Nomor')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('hari')
                    ->label('Hari Piket')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('jam_piket')
                    ->label('Jam Piket')
                    ->state(fn (JadwalSupir $record): string => substr((string) $record->jam_mulai, 0, 5) . ' - ' . substr((string) $record->jam_selesai, 0, 5)),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Cuti' => 'warning',
                        'Libur' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('hari')
                    ->label('Hari Piket')
                    ->options([
                        'Senin' => 'Senin',
                        'Selasa' => 'Selasa',
                        'Rabu' => 'Rabu',
                        'Kamis' => 'Kamis',
                        'Jumat' => 'Jumat',
                        'Sabtu' => 'Sabtu',
                        'Minggu' => 'Minggu',
                        'Setiap Hari' => 'Setiap Hari',
                    ]),
                SelectFilter::make('status')
                    ->label('Status Shift')
                    ->options([
                        'Aktif' => 'Aktif',
                        'Libur' => 'Libur',
                        'Cuti' => 'Cuti',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJadwalSupirs::route('/'),
            'create' => Pages\CreateJadwalSupir::route('/create'),
            'edit' => Pages\EditJadwalSupir::route('/{record}/edit'),
        ];
    }
}
