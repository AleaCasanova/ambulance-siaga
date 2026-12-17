<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RumahSakitResource\Pages;
use App\Models\RumahSakit;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RumahSakitResource extends Resource
{
    protected static ?string $model = RumahSakit::class;

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?string $slug = 'rumah-sakit';

    protected static string | UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Rumah Sakit';

    protected static ?string $modelLabel = 'Rumah Sakit';

    protected static ?string $pluralModelLabel = 'Rumah Sakit';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 3;

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['nama', 'alamat', 'telepon'];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Rumah Sakit Rujukan')
                ->columns(2)
                ->schema([
                    TextInput::make('nama')
                        ->label('Nama Rumah Sakit / Faskes')
                        ->required()
                        ->maxLength(150)
                        ->columnSpanFull(),
                    Textarea::make('alamat')
                        ->label('Alamat Lengkap')
                        ->required()
                        ->maxLength(255)
                        ->rows(3)
                        ->columnSpanFull(),
                    TextInput::make('telepon')
                        ->label('Hotline IGD / Telepon')
                        ->tel()
                        ->maxLength(30),
                    TextInput::make('kapasitas_igd')
                        ->label('Kapasitas / Layanan IGD')
                        ->default('Tersedia 24 Jam')
                        ->maxLength(50),
                ]),

            Section::make('Koordinat GPS Lokasi')
                ->columns(2)
                ->schema([
                    TextInput::make('lat')
                        ->label('Latitude')
                        ->numeric()
                        ->required()
                        ->default(-7.7188)
                        ->step('any'),
                    TextInput::make('lng')
                        ->label('Longitude')
                        ->numeric()
                        ->required()
                        ->default(109.0159)
                        ->step('any'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('nama', 'asc')
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Rumah Sakit')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('alamat')
                    ->label('Alamat')
                    ->searchable()
                    ->limit(50)
                    ->wrap(),
                TextColumn::make('telepon')
                    ->label('Hotline IGD')
                    ->placeholder('-')
                    ->copyable()
                    ->searchable(),
                TextColumn::make('kapasitas_igd')
                    ->label('Layanan IGD')
                    ->badge()
                    ->color('success')
                    ->placeholder('-'),
                TextColumn::make('koordinat')
                    ->label('Koordinat GPS')
                    ->state(fn (RumahSakit $record): string => number_format((float) $record->lat, 5) . ', ' . number_format((float) $record->lng, 5))
                    ->fontFamily(FontFamily::Mono),
            ])
            ->filters([])
            ->recordActions([
                Action::make('googleMaps')
                    ->label('Peta')
                    ->icon('heroicon-o-map-pin')
                    ->color('info')
                    ->url(fn (RumahSakit $record): string => "https://www.google.com/maps?q={$record->lat},{$record->lng}", shouldOpenInNewTab: true),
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
            'index' => Pages\ListRumahSakits::route('/'),
            'create' => Pages\CreateRumahSakit::route('/create'),
            'edit' => Pages\EditRumahSakit::route('/{record}/edit'),
        ];
    }
}
