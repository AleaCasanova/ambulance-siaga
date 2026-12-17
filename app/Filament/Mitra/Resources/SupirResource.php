<?php

namespace App\Filament\Mitra\Resources;

use App\Filament\Mitra\Resources\SupirResource\Pages;
use App\Models\Mitra;
use App\Models\Supir;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use UnitEnum;

class SupirResource extends Resource
{
    protected static ?string $model = Supir::class;

    protected static ?string $slug = 'pengemudi-mitra';

    protected static string | UnitEnum | null $navigationGroup = 'Operasional Mitra';

    protected static ?string $navigationLabel = 'Pengemudi Saya';

    protected static ?string $modelLabel = 'Pengemudi';

    protected static ?string $pluralModelLabel = 'Pengemudi';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        $mitra = Mitra::resolveForUser(auth()->user());

        return parent::getEloquentQuery()
            ->with(['user', 'jadwal.ambulans'])
            ->where('mitra_id', $mitra?->id ?? 0);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun Login Pengemudi')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Lengkap Pengemudi')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('Email Login')
                        ->email()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->disabled(fn (string $operation): bool => $operation === 'edit')
                        ->dehydrated(fn (string $operation): bool => $operation === 'create')
                        ->rules(fn (string $operation): array => $operation === 'create' ? ['unique:users,email'] : []),
                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->minLength(6)
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Kosongkan jika tidak ingin mengubah password.' : null),
                    TextInput::make('no_wa')
                        ->label('No. Telepon / WhatsApp')
                        ->tel()
                        ->maxLength(30),
                ]),

            Section::make('Data Kendaraan & Lisensi')
                ->columns(2)
                ->schema([
                    TextInput::make('nomor_sim')
                        ->label('Nomor SIM')
                        ->required()
                        ->maxLength(50),
                    TextInput::make('nomor_stnk')
                        ->label('Nomor STNK')
                        ->maxLength(50),
                    TextInput::make('plat_nomor')
                        ->label('Plat Nomor Kendaraan')
                        ->maxLength(30),
                    TextInput::make('merk_kendaraan')
                        ->label('Merk / Model Kendaraan')
                        ->maxLength(100),
                    Toggle::make('status_online')
                        ->label('Status Siaga (Online)')
                        ->default(true)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Nama Pengemudi')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('no_wa')
                    ->label('No. WhatsApp')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('nomor_sim')
                    ->label('Nomor SIM')
                    ->searchable(),
                TextColumn::make('plat_nomor')
                    ->label('Plat Nomor')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),
                TextColumn::make('merk_kendaraan')
                    ->label('Kendaraan')
                    ->placeholder('-')
                    ->toggleable(),
                IconColumn::make('status_online')
                    ->label('Siaga')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('status_online')
                    ->label('Status Piket')
                    ->trueLabel('Online / Siaga')
                    ->falseLabel('Offline'),
            ])
            ->recordActions([
                Action::make('toggleOnline')
                    ->label(fn (Supir $record): string => $record->status_online ? 'Set Offline' : 'Set Siaga')
                    ->icon(fn (Supir $record): string => $record->status_online ? 'heroicon-o-pause-circle' : 'heroicon-o-signal')
                    ->color(fn (Supir $record): string => $record->status_online ? 'gray' : 'success')
                    ->action(function (Supir $record): void {
                        $record->update(['status_online' => ! $record->status_online]);

                        $name = $record->user?->name ?? 'Pengemudi';

                        Notification::make()
                            ->title("Status piket {$name} berhasil diperbarui.")
                            ->success()
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (Supir $record): void {
                        $record->user?->delete();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                $record->user?->delete();
                                $record->delete();
                            }
                        }),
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
            'index' => Pages\ListSupirs::route('/'),
            'create' => Pages\CreateSupir::route('/create'),
            'edit' => Pages\EditSupir::route('/{record}/edit'),
        ];
    }
}
