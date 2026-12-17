<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\AmbulansResource\Pages;
use App\Models\Ambulans;
use App\Models\Mitra;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class AmbulansResource extends Resource
{
    protected static ?string $model = Ambulans::class;

    protected static ?string $recordTitleAttribute = 'kode_ambulans';

    protected static ?string $slug = 'armada-ambulans';

    protected static string | UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Armada Ambulans';

    protected static ?string $modelLabel = 'Armada Ambulans';

    protected static ?string $pluralModelLabel = 'Armada Ambulans';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-truck';

    protected static ?int $navigationSort = 2;

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['kode_ambulans', 'plat_nomor', 'jenis_ambulans'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas & Spesifikasi Armada')
                ->columns(2)
                ->schema([
                    Select::make('mitra_id')
                        ->label('Kepemilikan / Lembaga Mitra')
                        ->relationship('mitra', 'nama_mitra', fn (Builder $query) => $query->orderBy('nama_mitra'))
                        ->searchable()
                        ->preload()
                        ->placeholder('Pusat (Armada Utama Ambulans Siaga)')
                        ->nullable()
                        ->columnSpanFull(),
                    TextInput::make('kode_ambulans')
                        ->label('Kode Armada')
                        ->placeholder('Cth: AMB-01')
                        ->required()
                        ->maxLength(50)
                        ->unique(ignoreRecord: true)
                        ->dehydrateStateUsing(fn (string $state): string => strtoupper(trim($state))),
                    TextInput::make('plat_nomor')
                        ->label('Plat Nomor')
                        ->placeholder('Cth: R 9988 SC')
                        ->required()
                        ->maxLength(30)
                        ->unique(ignoreRecord: true)
                        ->dehydrateStateUsing(fn (string $state): string => strtoupper(trim($state))),
                    Select::make('jenis_ambulans')
                        ->label('Jenis Armada / Layanan')
                        ->options([
                            'Ambulans Gawat Darurat (AGD)' => 'Ambulans Gawat Darurat (AGD)',
                            'Ambulans Transport Medis' => 'Ambulans Transport Medis',
                            'Ambulans Jenazah tanpa tarif' => 'Ambulans Jenazah (Tanpa Tarif)',
                            'Ambulans Jenazah gratis' => 'Ambulans Jenazah (Tanpa Tarif)',
                            'Darurat & Jenazah' => 'Darurat & Jenazah',
                            'Emergency Medis (VIP)' => 'Emergency Medis (VIP)',
                            'Transport Medis / Pasien' => 'Transport Medis / Pasien',
                            'Darurat / Medis' => 'Darurat / Medis',
                        ])
                        ->default('Ambulans Gawat Darurat (AGD)')
                        ->required(),
                    Select::make('status')
                        ->label('Status Operasional')
                        ->options([
                            'Tersedia' => 'Tersedia (Siaga Menerima Tugas)',
                            'Ditugaskan' => 'Sedang Ditugaskan',
                            'Perawatan' => 'Perawatan / Service',
                            'Tidak Aktif' => 'Tidak Aktif',
                        ])
                        ->default('Tersedia')
                        ->required(),
                    TextInput::make('kapasitas_medis')
                        ->label('Kapasitas Medis')
                        ->placeholder('Cth: 1 Pasien + 2 Pendamping')
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Textarea::make('perlengkapan_medis')
                        ->label('Daftar Perlengkapan Medis')
                        ->rows(3)
                        ->maxLength(500)
                        ->placeholder('Contoh: Tabung Oksigen, Stretcher, P3K Kit, Tensi Meter...')
                        ->columnSpanFull(),
                    Textarea::make('catatan')
                        ->label('Catatan Tambahan')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('mitra');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('kode_ambulans', 'asc')
            ->columns([
                TextColumn::make('kode_ambulans')
                    ->label('Kode Armada')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('plat_nomor')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('mitra.nama_mitra')
                    ->label('Kepemilikan')
                    ->placeholder('Pusat (Armada Siaga)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis_ambulans')
                    ->label('Jenis Layanan')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Tersedia' => 'success',
                        'Ditugaskan' => 'info',
                        'Perawatan' => 'warning',
                        'Tidak Aktif' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('perlengkapan_medis')
                    ->label('Perlengkapan Medis')
                    ->limit(40)
                    ->placeholder('-')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Operasional')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Ditugaskan' => 'Ditugaskan',
                        'Perawatan' => 'Perawatan',
                        'Tidak Aktif' => 'Tidak Aktif',
                    ]),
                SelectFilter::make('kepemilikan')
                    ->label('Kepemilikan')
                    ->options(fn (): array => ['pusat' => 'Pusat (Armada Utama)'] + Mitra::orderBy('nama_mitra')->pluck('nama_mitra', 'id')->all())
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (! filled($value)) {
                            return $query;
                        }

                        if ($value === 'pusat') {
                            return $query->whereNull('mitra_id');
                        }

                        return $query->where('mitra_id', (int) $value);
                    }),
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
            'index' => Pages\ListAmbulans::route('/'),
            'create' => Pages\CreateAmbulans::route('/create'),
            'edit' => Pages\EditAmbulans::route('/{record}/edit'),
        ];
    }
}
