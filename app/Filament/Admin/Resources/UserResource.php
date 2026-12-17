<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\Masyarakat;
use App\Models\Mitra;
use App\Models\Role;
use App\Models\Supir;
use App\Models\User;
use App\Services\AdminNotificationService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $slug = 'pengguna';

    protected static string | UnitEnum | null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $modelLabel = 'Pengguna';

    protected static ?string $pluralModelLabel = 'Pengguna';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 1;

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email', 'phone'];
    }

    /**
     * @var array<int, string>
     */
    protected static array $roleNameCache = [];

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('is_active', false)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function isRole(?int $roleId, string $roleName): bool
    {
        if (! $roleId) {
            return false;
        }

        if (! array_key_exists($roleId, static::$roleNameCache)) {
            static::$roleNameCache[$roleId] = Role::find($roleId)?->name ?? '';
        }

        return static::$roleNameCache[$roleId] === $roleName;
    }

    public static function syncRelationalProfile(User $user, array $profileData): void
    {
        $role = $user->role ?? Role::find($user->role_id);

        if (! $role) {
            return;
        }

        if ($role->name === 'supir') {
            $supirData = $profileData['supir_data'] ?? [];
            $existing = Supir::where('user_id', $user->id)->first();

            $payload = [
                'mitra_id' => $supirData['mitra_id'] ?? null,
                'no_wa' => ($supirData['no_wa'] ?? null) ?: $user->phone,
                'nik' => $supirData['nik'] ?? null,
                'merk_kendaraan' => ($supirData['merk_kendaraan'] ?? null) ?: '-',
                'plat_nomor' => ($supirData['plat_nomor'] ?? null) ?: '-',
                'nomor_sim' => ($supirData['nomor_sim'] ?? null) ?: 'SIM-' . $user->id,
                'nomor_stnk' => ($supirData['nomor_stnk'] ?? null) ?: '-',
                'nomor_skck' => $supirData['nomor_skck'] ?? null,
                'foto_ktp' => $supirData['foto_ktp'] ?? null,
                'foto_sim' => $supirData['foto_sim'] ?? null,
                'foto_stnk' => $supirData['foto_stnk'] ?? null,
                'foto_skck' => $supirData['foto_skck'] ?? null,
                'status_online' => (bool) ($supirData['status_online'] ?? false),
                'lokasi_terakhir_lat' => $existing?->lokasi_terakhir_lat ?? -7.7188,
                'lokasi_terakhir_lng' => $existing?->lokasi_terakhir_lng ?? 109.0159,
            ];

            Supir::updateOrCreate(['user_id' => $user->id], $payload);
        } elseif ($role->name === 'mitra') {
            $mitraData = $profileData['mitra_data'] ?? [];

            Mitra::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_mitra' => ($mitraData['nama_mitra'] ?? null) ?: 'Mitra Lembaga',
                    'penanggung_jawab' => ($mitraData['penanggung_jawab'] ?? null) ?: $user->name,
                    'nik_pj' => ($mitraData['nik_pj'] ?? null) ?: '-',
                    'no_telp' => ($mitraData['no_telp'] ?? null) ?: $user->phone,
                    'alamat' => ($mitraData['alamat'] ?? null) ?: '-',
                    'nomor_legalitas' => ($mitraData['nomor_legalitas'] ?? null) ?: '-',
                    'plat_nomor_unit' => ($mitraData['plat_nomor_unit'] ?? null) ?: '-',
                    'merk_kendaraan' => ($mitraData['merk_kendaraan'] ?? null) ?: '-',
                    'foto_ktp_pj' => $mitraData['foto_ktp_pj'] ?? null,
                    'foto_legalitas' => $mitraData['foto_legalitas'] ?? null,
                    'foto_ambulans' => $mitraData['foto_ambulans'] ?? null,
                    'is_active' => (bool) $user->is_active,
                ]
            );
        } elseif ($role->name === 'masyarakat') {
            $masyarakatData = $profileData['masyarakat_data'] ?? [];

            Masyarakat::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nik' => ($masyarakatData['nik'] ?? null) ?: '-',
                    'alamat' => ($masyarakatData['alamat'] ?? null) ?: '-',
                    'tanggal_lahir' => $masyarakatData['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $masyarakatData['jenis_kelamin'] ?? null,
                    'kontak_darurat' => ($masyarakatData['kontak_darurat'] ?? null) ?: $user->phone,
                ]
            );
        }
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Akun')
                ->columns(2)
                ->schema([
                    FileUpload::make('avatar')
                        ->label('Foto Profil')
                        ->image()
                        ->avatar()
                        ->disk('public')
                        ->directory('avatars')
                        ->nullable()
                        ->columnSpanFull(),
                    TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                    TextInput::make('phone')
                        ->label('No. Telepon / HP')
                        ->tel()
                        ->maxLength(20),
                    Select::make('role_id')
                        ->label('Peran (Role)')
                        ->relationship('role', 'label')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(),
                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->minLength(6)
                        ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->helperText(fn (string $operation): ?string => $operation === 'edit' ? 'Kosongkan jika tidak ingin mengubah password.' : null),
                    Toggle::make('is_active')
                        ->label('Status Akun Aktif / Terverifikasi')
                        ->default(true)
                        ->disabled(fn (?User $record): bool => $record !== null && $record->id === auth()->id())
                        ->helperText('Aktifkan untuk menyetujui akun pendaftar baru.'),
                ]),

            Section::make('Profil & Dokumen Supir')
                ->columns(2)
                ->visible(fn (Get $get): bool => static::isRole($get('role_id') ? (int) $get('role_id') : null, 'supir'))
                ->schema([
                    Select::make('supir_data.mitra_id')
                        ->label('Naungan Mitra (Opsional)')
                        ->options(fn () => Mitra::orderBy('nama_mitra')->pluck('nama_mitra', 'id'))
                        ->searchable()
                        ->placeholder('Mandiri / Pusat')
                        ->nullable(),
                    TextInput::make('supir_data.no_wa')
                        ->label('Nomor WhatsApp')
                        ->maxLength(30),
                    TextInput::make('supir_data.nik')
                        ->label('NIK')
                        ->maxLength(30),
                    TextInput::make('supir_data.merk_kendaraan')
                        ->label('Merk Kendaraan')
                        ->maxLength(100),
                    TextInput::make('supir_data.plat_nomor')
                        ->label('Plat Nomor')
                        ->maxLength(30),
                    TextInput::make('supir_data.nomor_sim')
                        ->label('Nomor SIM')
                        ->maxLength(50),
                    TextInput::make('supir_data.nomor_stnk')
                        ->label('Nomor STNK')
                        ->maxLength(50),
                    TextInput::make('supir_data.nomor_skck')
                        ->label('Nomor SKCK')
                        ->maxLength(50),
                    Toggle::make('supir_data.status_online')
                        ->label('Status Online / Siaga')
                        ->default(false)
                        ->columnSpanFull(),
                    FileUpload::make('supir_data.foto_ktp')
                        ->label('Foto KTP')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_supir')
                        ->openable()
                        ->downloadable(),
                    FileUpload::make('supir_data.foto_sim')
                        ->label('Foto SIM')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_supir')
                        ->openable()
                        ->downloadable(),
                    FileUpload::make('supir_data.foto_stnk')
                        ->label('Foto STNK')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_supir')
                        ->openable()
                        ->downloadable(),
                    FileUpload::make('supir_data.foto_skck')
                        ->label('Foto SKCK')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_supir')
                        ->openable()
                        ->downloadable(),
                ]),

            Section::make('Profil & Legalitas Mitra Lembaga')
                ->columns(2)
                ->visible(fn (Get $get): bool => static::isRole($get('role_id') ? (int) $get('role_id') : null, 'mitra'))
                ->schema([
                    TextInput::make('mitra_data.nama_mitra')
                        ->label('Nama Lembaga / Mitra')
                        ->maxLength(255),
                    TextInput::make('mitra_data.penanggung_jawab')
                        ->label('Penanggung Jawab')
                        ->maxLength(255),
                    TextInput::make('mitra_data.nik_pj')
                        ->label('NIK Penanggung Jawab')
                        ->maxLength(30),
                    TextInput::make('mitra_data.no_telp')
                        ->label('No. Telepon / WA Lembaga')
                        ->maxLength(30),
                    Textarea::make('mitra_data.alamat')
                        ->label('Alamat Unit / Sekretariat')
                        ->rows(2)
                        ->columnSpanFull(),
                    TextInput::make('mitra_data.nomor_legalitas')
                        ->label('Nomor Legalitas')
                        ->maxLength(100),
                    TextInput::make('mitra_data.merk_kendaraan')
                        ->label('Merk Kendaraan Unit')
                        ->maxLength(100),
                    TextInput::make('mitra_data.plat_nomor_unit')
                        ->label('Plat Nomor Unit')
                        ->maxLength(30),
                    FileUpload::make('mitra_data.foto_ktp_pj')
                        ->label('Foto KTP PJ')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_mitra')
                        ->openable()
                        ->downloadable(),
                    FileUpload::make('mitra_data.foto_legalitas')
                        ->label('Foto Legalitas')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_mitra')
                        ->openable()
                        ->downloadable(),
                    FileUpload::make('mitra_data.foto_ambulans')
                        ->label('Foto Armada Ambulans')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen_mitra')
                        ->openable()
                        ->downloadable(),
                ]),

            Section::make('Profil Masyarakat')
                ->columns(2)
                ->visible(fn (Get $get): bool => static::isRole($get('role_id') ? (int) $get('role_id') : null, 'masyarakat'))
                ->schema([
                    TextInput::make('masyarakat_data.nik')
                        ->label('NIK')
                        ->maxLength(30),
                    TextInput::make('masyarakat_data.kontak_darurat')
                        ->label('Kontak Darurat')
                        ->maxLength(30),
                    DatePicker::make('masyarakat_data.tanggal_lahir')
                        ->label('Tanggal Lahir'),
                    Select::make('masyarakat_data.jenis_kelamin')
                        ->label('Jenis Kelamin')
                        ->options([
                            'L' => 'Laki-laki',
                            'P' => 'Perempuan',
                        ]),
                    Textarea::make('masyarakat_data.alamat')
                        ->label('Alamat Lengkap')
                        ->rows(2)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['role', 'supir.mitra', 'mitra', 'masyarakat']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->orderBy('is_active', 'asc')->orderBy('created_at', 'desc'))
            ->columns([
                ImageColumn::make('avatar_url')
                    ->label('Foto')
                    ->circular()
                    ->imageSize(36),
                TextColumn::make('name')
                    ->label('Nama')
                    ->weight('bold')
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function (Builder $q) use ($search) {
                            $q->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%")
                                ->orWhereHas('supir', function (Builder $s) use ($search) {
                                    $s->where('nomor_sim', 'like', "%{$search}%")
                                        ->orWhere('plat_nomor', 'like', "%{$search}%")
                                        ->orWhereHas('mitra', fn (Builder $m) => $m->where('nama_mitra', 'like', "%{$search}%"));
                                })
                                ->orWhereHas('mitra', function (Builder $m) use ($search) {
                                    $m->where('nama_mitra', 'like', "%{$search}%")
                                        ->orWhere('plat_nomor_unit', 'like', "%{$search}%")
                                        ->orWhere('nomor_legalitas', 'like', "%{$search}%");
                                })
                                ->orWhereHas('masyarakat', function (Builder $ms) use ($search) {
                                    $ms->where('nik', 'like', "%{$search}%")
                                        ->orWhere('alamat', 'like', "%{$search}%");
                                });
                        });
                    }),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),
                TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('role.label')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (?User $record): string => match ($record?->role?->name) {
                        'admin' => 'danger',
                        'operator' => 'info',
                        'mitra' => 'primary',
                        'supir' => 'warning',
                        default => 'gray',
                    }),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role_id')
                    ->label('Peran')
                    ->relationship('role', 'label'),
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Aktif / Terverifikasi')
                    ->falseLabel('Menunggu Verifikasi'),
            ])
            ->recordActions([
                Action::make('toggleActive')
                    ->label(fn (User $record): string => $record->is_active ? 'Nonaktifkan' : 'Verifikasi & Aktifkan')
                    ->icon(fn (User $record): string => $record->is_active ? 'heroicon-o-x-circle' : 'heroicon-o-check-badge')
                    ->color(fn (User $record): string => $record->is_active ? 'warning' : 'success')
                    ->hidden(fn (User $record): bool => $record->id === auth()->id())
                    ->requiresConfirmation()
                    ->action(function (User $record): void {
                        $newStatus = ! $record->is_active;
                        $record->update(['is_active' => $newStatus]);
                        $record->mitra?->update(['is_active' => $newStatus]);

                        if ($newStatus) {
                            AdminNotificationService::notifyAccountActivated($record);

                            Notification::make()
                                ->title("Akun '{$record->name}' berhasil diverifikasi dan diaktifkan.")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title("Akun '{$record->name}' telah dinonaktifkan.")
                                ->warning()
                                ->send();
                        }
                    }),
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id())
                    ->before(function (User $record): void {
                        $record->supir?->delete();
                        $record->mitra?->delete();
                        $record->masyarakat?->delete();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                if ($record->id === auth()->id()) {
                                    continue;
                                }

                                $record->supir?->delete();
                                $record->mitra?->delete();
                                $record->masyarakat?->delete();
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
