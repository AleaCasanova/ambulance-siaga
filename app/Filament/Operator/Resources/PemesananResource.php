<?php

namespace App\Filament\Operator\Resources;

use App\Filament\Operator\Resources\PemesananResource\Pages;
use App\Models\Ambulans;
use App\Models\Pemesanan;
use App\Models\Supir;
use App\Services\AuditLogService;
use App\Services\PemesananService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Throwable;
use UnitEnum;

class PemesananResource extends Resource
{
    protected static ?string $model = Pemesanan::class;

    protected static ?string $recordTitleAttribute = 'kode_order';

    protected static ?string $slug = 'pesanan-darurat';

    protected static string | UnitEnum | null $navigationGroup = 'Operasional Darurat';

    protected static ?string $navigationLabel = 'Pesanan Darurat';

    protected static ?string $modelLabel = 'Pesanan Darurat';

    protected static ?string $pluralModelLabel = 'Pesanan Darurat';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-phone-arrow-down-left';

    protected static ?int $navigationSort = 1;

    /**
     * @return array<string>
     */
    public static function getGloballySearchableAttributes(): array
    {
        return ['kode_order', 'nama_pasien', 'lokasi_jemput'];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::where('status', 'menunggu')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function calculateDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadiusKm * $c;
    }

    /**
     * @return array<int, string>
     */
    public static function getOnlineDriverOptionsForOrder(Pemesanan $record): array
    {
        $orderLat = (float) ($record->jemput_lat ?: -7.7188);
        $orderLng = (float) ($record->jemput_lng ?: 109.0159);

        return Supir::with('user')
            ->where('status_online', true)
            ->get()
            ->map(function (Supir $supir) use ($orderLat, $orderLng): array {
                $driverLat = (float) ($supir->lokasi_terakhir_lat ?? -7.7188);
                $driverLng = (float) ($supir->lokasi_terakhir_lng ?? 109.0159);
                $distKm = static::calculateDistanceKm($orderLat, $orderLng, $driverLat, $driverLng);
                $name = $supir->user?->name ?? 'Supir #' . $supir->id;
                $plat = $supir->plat_nomor ?: '-';

                return [
                    'id' => $supir->id,
                    'distance' => $distKm,
                    'label' => "{$name} ({$plat}) — ±" . number_format($distKm, 1) . ' km',
                ];
            })
            ->sortBy('distance')
            ->pluck('label', 'id')
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public static function getAvailableAmbulanceOptions(): array
    {
        return Ambulans::where('status', 'Tersedia')
            ->orderBy('kode_ambulans')
            ->get()
            ->mapWithKeys(fn (Ambulans $amb): array => [
                $amb->id => "{$amb->kode_ambulans} — {$amb->plat_nomor} ({$amb->jenis_ambulans})",
            ])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public static function getStatusOptions(): array
    {
        return [
            'menunggu' => 'Menunggu Dispatcher',
            'menunggu_konfirmasi_supir' => 'Menunggu Konfirmasi Supir',
            'diproses' => 'Diproses / Ditugaskan',
            'menuju_lokasi' => 'Menuju Lokasi Jemput',
            'membawa_pasien' => 'Membawa Pasien ke RS',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    }

    public static function getStatusColor(string $status): string
    {
        return match ($status) {
            'menunggu' => 'danger',
            'menunggu_konfirmasi_supir' => 'warning',
            'diproses', 'menuju_lokasi', 'membawa_pasien' => 'info',
            'selesai' => 'success',
            'dibatalkan' => 'gray',
            default => 'gray',
        };
    }

    public static function makeDispatchAction(string $name = 'dispatch'): Action
    {
        return Action::make($name)
            ->label('Tugaskan')
            ->icon('heroicon-o-paper-airplane')
            ->color('success')
            ->visible(fn (Pemesanan $record): bool => in_array($record->status, ['menunggu', 'menunggu_konfirmasi_supir'], true))
            ->modalHeading(fn (Pemesanan $record): string => "Dispatch Armada · {$record->kode_order}")
            ->modalDescription(fn (Pemesanan $record): string => "Pasien: {$record->nama_pasien} | Jemput: {$record->lokasi_jemput}")
            ->schema(fn (Pemesanan $record): array => [
                Select::make('ambulans_id')
                    ->label('Pilih Armada Ambulans Siaga')
                    ->options(static::getAvailableAmbulanceOptions())
                    ->searchable()
                    ->required()
                    ->helperText('Hanya menampilkan unit ambulans berstatus Tersedia.'),
                Select::make('supir_id')
                    ->label('Pilih Pengemudi / Supir Online')
                    ->options(static::getOnlineDriverOptionsForOrder($record))
                    ->searchable()
                    ->required()
                    ->helperText('Diurutkan dari posisi terdekat ke titik penjemputan pasien.'),
            ])
            ->action(function (Pemesanan $record, array $data): void {
                try {
                    app(PemesananService::class)->assignAmbulanceAndDriver(
                        $record->id,
                        (int) $data['ambulans_id'],
                        (int) $data['supir_id'],
                        (int) auth()->id(),
                    );

                    Notification::make()
                        ->title("Armada & supir berhasil ditugaskan untuk #{$record->kode_order}.")
                        ->success()
                        ->send();
                } catch (Throwable $e) {
                    Notification::make()
                        ->title('Gagal Menugaskan Armada')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function makeCancelAction(string $name = 'batalkan'): Action
    {
        return Action::make($name)
            ->label('Batalkan')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->visible(fn (Pemesanan $record): bool => ! in_array($record->status, ['selesai', 'dibatalkan'], true))
            ->modalHeading(fn (Pemesanan $record): string => "Batalkan Pesanan #{$record->kode_order}")
            ->schema([
                Textarea::make('cancel_reason')
                    ->label('Alasan Pembatalan')
                    ->required()
                    ->minLength(3)
                    ->rows(3),
            ])
            ->action(function (Pemesanan $record, array $data): void {
                try {
                    app(PemesananService::class)->updateStatus(
                        $record->id,
                        'dibatalkan',
                        $data['cancel_reason'],
                        (int) auth()->id(),
                    );

                    Notification::make()
                        ->title("Pesanan #{$record->kode_order} berhasil dibatalkan.")
                        ->warning()
                        ->send();
                } catch (Throwable $e) {
                    Notification::make()
                        ->title('Gagal Membatalkan Pesanan')
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }
            });
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Pasien & Kegawatdaruratan')
                ->columns(3)
                ->schema([
                    TextInput::make('nama_pasien')
                        ->label('Nama Pasien')
                        ->required()
                        ->maxLength(150),
                    TextInput::make('nik_pasien')
                        ->label('NIK Pasien')
                        ->maxLength(30)
                        ->placeholder('16 digit NIK / Belum Diketahui'),
                    TextInput::make('usia_pasien')
                        ->label('Usia Pasien')
                        ->maxLength(30)
                        ->placeholder('Cth: 45 Tahun'),
                    TextInput::make('no_hp_kontak')
                        ->label('No. HP / Kontak Pasien')
                        ->tel()
                        ->maxLength(30),
                    Select::make('tipe_pasien')
                        ->label('Kategori Pasien')
                        ->options([
                            'baru' => 'Pasien Baru',
                            'rutin' => 'Pasien Rutin',
                        ])
                        ->default('baru'),
                    Select::make('prioritas')
                        ->label('Prioritas Triase')
                        ->options([
                            'tinggi' => 'Tinggi (Kritis / Darurat)',
                            'sedang' => 'Sedang (Butuh Segera)',
                            'rendah' => 'Rendah (Non-Darurat / Terjadwal)',
                        ])
                        ->default('tinggi')
                        ->required(),
                    TextInput::make('keperluan_penggunaan')
                        ->label('Keperluan Layanan')
                        ->default('IGD Darurat')
                        ->maxLength(150),
                    Select::make('status')
                        ->label('Status Pesanan')
                        ->options(static::getStatusOptions())
                        ->default('menunggu')
                        ->visible(fn (string $operation): bool => $operation === 'edit')
                        ->required(),
                    Toggle::make('is_form_complete')
                        ->label('Data Medis & Dokumen Lengkap')
                        ->visible(fn (string $operation): bool => $operation === 'edit')
                        ->helperText('Aktifkan jika identitas pasien serta foto KTP & KK sudah lengkap.'),
                    Textarea::make('kondisi_pasien')
                        ->label('Kondisi Pasien / Situasi Darurat')
                        ->default('Kondisi darurat medis (Hotline Manual)')
                        ->required()
                        ->maxLength(500)
                        ->rows(2)
                        ->columnSpanFull(),
                ]),

            Section::make('Pemohon, Pendamping & Dokumen (KTP / KK)')
                ->columns(4)
                ->collapsed(fn (string $operation): bool => $operation === 'create')
                ->schema([
                    TextInput::make('nama_pendamping')
                        ->label('Nama Pemohon / Pendamping')
                        ->maxLength(120),
                    TextInput::make('hubungan_pendamping')
                        ->label('Hubungan dengan Pasien')
                        ->placeholder('Cth: Diri Sendiri, Anak, Istri')
                        ->maxLength(60),
                    TextInput::make('no_hp_pendamping')
                        ->label('No. WA / HP Pendamping')
                        ->tel()
                        ->maxLength(30),
                    TextInput::make('jumlah_pendamping')
                        ->label('Jumlah Pendamping')
                        ->numeric()
                        ->default(1)
                        ->minValue(0)
                        ->maxValue(10),
                    FileUpload::make('foto_ktp')
                        ->label('Foto KTP Pasien')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen/pasien/ktp')
                        ->maxSize(5120)
                        ->nullable()
                        ->columnSpan(2),
                    FileUpload::make('foto_kk')
                        ->label('Foto Kartu Keluarga (KK)')
                        ->image()
                        ->disk('public')
                        ->directory('dokumen/pasien/kk')
                        ->maxSize(5120)
                        ->nullable()
                        ->columnSpan(2),
                ]),

            Section::make('Lokasi Penjemputan & Rujukan')
                ->columns(3)
                ->schema([
                    Textarea::make('lokasi_jemput')
                        ->label('Alamat / Patokan Penjemputan')
                        ->required()
                        ->maxLength(255)
                        ->rows(2)
                        ->columnSpan(2),
                    Select::make('rumah_sakit_id')
                        ->label('Rumah Sakit Rujukan')
                        ->relationship('rumahSakit', 'nama')
                        ->searchable()
                        ->preload()
                        ->placeholder('Ditentukan Dispatcher / RS Terdekat')
                        ->nullable()
                        ->columnSpan(1),
                    TextInput::make('jemput_lat')
                        ->label('Latitude Jemput')
                        ->numeric()
                        ->required()
                        ->default(-7.7188)
                        ->step('any'),
                    TextInput::make('jemput_lng')
                        ->label('Longitude Jemput')
                        ->numeric()
                        ->required()
                        ->default(109.0159)
                        ->step('any'),
                    Textarea::make('catatan_tambahan')
                        ->label('Catatan Tambahan')
                        ->rows(2)
                        ->columnSpan(1),
                ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Pasien & Pesanan')
                ->columns(4)
                ->schema([
                    TextEntry::make('kode_order')
                        ->label('Kode Order')
                        ->weight('bold')
                        ->copyable()
                        ->fontFamily(FontFamily::Mono),
                    TextEntry::make('status')
                        ->label('Status')
                        ->badge()
                        ->formatStateUsing(fn (Pemesanan $record): string => $record->status_label)
                        ->color(fn (string $state): string => static::getStatusColor($state)),
                    TextEntry::make('prioritas')
                        ->label('Prioritas Triase')
                        ->badge()
                        ->formatStateUsing(fn (?string $state): string => strtoupper($state ?: 'TINGGI'))
                        ->color(fn (?string $state): string => match ($state) {
                            'tinggi' => 'danger',
                            'sedang' => 'warning',
                            'rendah' => 'info',
                            default => 'gray',
                        }),
                    TextEntry::make('nama_pasien')
                        ->label('Nama Pasien')
                        ->weight('bold'),
                    TextEntry::make('nik_pasien')
                        ->label('NIK Pasien')
                        ->fontFamily(FontFamily::Mono)
                        ->placeholder('-'),
                    TextEntry::make('usia_pasien')
                        ->label('Usia Pasien')
                        ->placeholder('-'),
                    TextEntry::make('no_hp_kontak')
                        ->label('No. HP Kontak')
                        ->placeholder('-'),
                    TextEntry::make('tipe_pasien')
                        ->label('Kategori Pasien')
                        ->badge()
                        ->formatStateUsing(fn (?string $state): string => $state === 'rutin' ? 'Pasien Rutin' : 'Pasien Baru')
                        ->color(fn (?string $state): string => $state === 'rutin' ? 'primary' : 'gray'),
                    TextEntry::make('kelengkapan_data')
                        ->label('Kelengkapan Formulir')
                        ->badge()
                        ->state(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'Belum Lengkap' : 'Lengkap')
                        ->color(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'warning' : 'success'),
                    TextEntry::make('keperluan_penggunaan')
                        ->label('Keperluan')
                        ->placeholder('-'),
                    TextEntry::make('diagnosa_medis')
                        ->label('Diagnosa Awal')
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

            Section::make('Pemohon & Pendamping Keluarga')
                ->columns(4)
                ->schema([
                    TextEntry::make('nama_pendamping')
                        ->label('Nama Pemohon / Pendamping')
                        ->placeholder('-'),
                    TextEntry::make('hubungan_pendamping')
                        ->label('Hubungan')
                        ->placeholder('Diri Sendiri'),
                    TextEntry::make('no_hp_pendamping')
                        ->label('No. WA / HP Pendamping')
                        ->placeholder('-'),
                    TextEntry::make('jumlah_pendamping')
                        ->label('Jumlah Pendamping')
                        ->formatStateUsing(fn ($state): string => ($state ?: 1) . ' Orang'),
                ]),

            Section::make('Dokumen Identitas Pasien (KTP & KK)')
                ->columns(2)
                ->schema([
                    ImageEntry::make('foto_ktp_url')
                        ->label('Foto KTP Pasien')
                        ->imageHeight(220)
                        ->placeholder('Foto KTP belum diunggah oleh pemohon.'),
                    ImageEntry::make('foto_kk_url')
                        ->label('Foto Kartu Keluarga (KK)')
                        ->imageHeight(220)
                        ->placeholder('Foto KK belum diunggah oleh pemohon.'),
                ]),

            Section::make('Lokasi, Rujukan, & Penugasan')
                ->columns(3)
                ->schema([
                    TextEntry::make('lokasi_jemput')
                        ->label('Alamat Jemput'),
                    TextEntry::make('tujuan')
                        ->label('RS Rujukan / Tujuan')
                        ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-'),
                    TextEntry::make('koordinat_jemput')
                        ->label('Koordinat GPS Jemput')
                        ->state(fn (Pemesanan $record): string => number_format((float) $record->jemput_lat, 6) . ', ' . number_format((float) $record->jemput_lng, 6))
                        ->fontFamily(FontFamily::Mono),
                    TextEntry::make('ambulans.kode_ambulans')
                        ->label('Armada Ditugaskan')
                        ->badge()
                        ->color('primary')
                        ->placeholder('Belum ditugaskan'),
                    TextEntry::make('supir.user.name')
                        ->label('Pengemudi')
                        ->placeholder('-'),
                    TextEntry::make('dispatcher.name')
                        ->label('Dispatcher')
                        ->placeholder('-'),
                    TextEntry::make('waktu_pesan')
                        ->label('Waktu Pesan')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                    TextEntry::make('waktu_respon')
                        ->label('Waktu Respon')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                    TextEntry::make('waktu_selesai')
                        ->label('Waktu Selesai')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                ]),

            Section::make('Foto Verifikasi Kondisi / Lokasi')
                ->columns(2)
                ->visible(fn (Pemesanan $record): bool => filled($record->photo_path))
                ->schema([
                    ImageEntry::make('photo_url')
                        ->label('Foto Verifikasi')
                        ->imageHeight(220)
                        ->columnSpanFull(),
                    TextEntry::make('photo_address')
                        ->label('Alamat GPS Foto')
                        ->placeholder('-'),
                    TextEntry::make('photo_taken_at')
                        ->label('Waktu Pengambilan Foto')
                        ->dateTime('d M Y H:i:s')
                        ->placeholder('-'),
                ]),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'supir.user', 'ambulans', 'rumahSakit', 'dispatcher']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->orderByRaw("CASE WHEN status = 'menunggu' THEN 0 ELSE 1 END ASC")
                ->orderByRaw("CASE WHEN prioritas = 'tinggi' THEN 1 WHEN prioritas = 'sedang' THEN 2 WHEN prioritas = 'rendah' THEN 3 ELSE 4 END ASC")
                ->orderBy('created_at', 'desc'))
            ->columns([
                TextColumn::make('kode_order')
                    ->label('Kode Order')
                    ->weight('bold')
                    ->copyable()
                    ->searchable()
                    ->fontFamily(FontFamily::Mono),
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
                    ->weight('bold')
                    ->description(fn (Pemesanan $record): ?string => $record->kondisi_pasien ? str($record->kondisi_pasien)->limit(35) : null)
                    ->searchable(),
                TextColumn::make('lokasi_jemput')
                    ->label('Lokasi Jemput')
                    ->limit(35)
                    ->searchable(),
                TextColumn::make('tujuan')
                    ->label('RS / Tujuan')
                    ->state(fn (Pemesanan $record): string => $record->rumahSakit?->nama ?? $record->tujuan_lokasi ?? '-')
                    ->limit(30),
                TextColumn::make('ambulans.kode_ambulans')
                    ->label('Armada')
                    ->badge()
                    ->color('primary')
                    ->placeholder('Belum ditugaskan'),
                TextColumn::make('supir.user.name')
                    ->label('Supir')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (Pemesanan $record): string => $record->status_label)
                    ->color(fn (string $state): string => static::getStatusColor($state)),
                TextColumn::make('kelengkapan')
                    ->label('Data & Dokumen')
                    ->badge()
                    ->state(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'Belum Lengkap' : 'Lengkap')
                    ->color(fn (Pemesanan $record): string => $record->needsFormCompletion() ? 'warning' : 'success'),
                TextColumn::make('created_at')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Pesanan')
                    ->options(static::getStatusOptions()),
                SelectFilter::make('prioritas')
                    ->label('Prioritas Triase')
                    ->options([
                        'tinggi' => 'Tinggi (Darurat)',
                        'sedang' => 'Sedang',
                        'rendah' => 'Rendah',
                    ]),
                Filter::make('belum_lengkap')
                    ->label('Data Pasien Belum Lengkap')
                    ->query(fn (Builder $query): Builder => $query->incompleteData()),
            ])
            ->recordActions([
                static::makeDispatchAction(),
                Action::make('followUpWa')
                    ->label('Follow Up WA')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('warning')
                    ->visible(fn (Pemesanan $record): bool => $record->needsFormCompletion() && filled($record->no_hp_pendamping ?: $record->no_hp_kontak))
                    ->url(function (Pemesanan $record): string {
                        $rawPhone = preg_replace('/[^0-9]/', '', (string) ($record->no_hp_pendamping ?: $record->no_hp_kontak));
                        if (str_starts_with($rawPhone, '0')) {
                            $rawPhone = '62' . substr($rawPhone, 1);
                        }
                        $msg = "Halo Bapak/Ibu " . ($record->nama_pendamping ?: $record->nama_pasien)
                            . ", kami dari tim Operasional Ambulans Siaga. Mohon kesediaannya melengkapi data pasien (NIK) serta foto KTP & KK untuk pesanan #{$record->kode_order} (Pasien: {$record->nama_pasien}) melalui menu Riwayat Pesanan di aplikasi Ambulans Siaga. Terima kasih.";

                        return "https://wa.me/{$rawPhone}?text=" . rawurlencode($msg);
                    }, shouldOpenInNewTab: true),
                Action::make('ubahPrioritas')
                    ->label('Prioritas')
                    ->icon('heroicon-o-flag')
                    ->color('warning')
                    ->visible(fn (Pemesanan $record): bool => ! in_array($record->status, ['selesai', 'dibatalkan'], true))
                    ->schema([
                        Select::make('prioritas')
                            ->label('Prioritas Triase')
                            ->options([
                                'tinggi' => 'Tinggi (Kritis / Darurat)',
                                'sedang' => 'Sedang (Butuh Segera)',
                                'rendah' => 'Rendah (Non-Darurat)',
                            ])
                            ->required(),
                    ])
                    ->fillForm(fn (Pemesanan $record): array => ['prioritas' => $record->prioritas ?: 'tinggi'])
                    ->action(function (Pemesanan $record, array $data): void {
                        $record->update(['prioritas' => $data['prioritas']]);

                        Notification::make()
                            ->title("Prioritas #{$record->kode_order} diubah ke " . strtoupper($data['prioritas']))
                            ->success()
                            ->send();
                    }),
                Action::make('ubahStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->schema([
                        Select::make('status')
                            ->label('Status Pesanan')
                            ->options(static::getStatusOptions())
                            ->required(),
                        Textarea::make('keterangan')
                            ->label('Keterangan (Opsional)')
                            ->rows(2),
                    ])
                    ->fillForm(fn (Pemesanan $record): array => ['status' => $record->status])
                    ->action(function (Pemesanan $record, array $data): void {
                        app(PemesananService::class)->updateStatus(
                            $record->id,
                            $data['status'],
                            $data['keterangan'] ?? null,
                            (int) auth()->id(),
                        );

                        Notification::make()
                            ->title("Status #{$record->kode_order} diperbarui menjadi {$data['status']}.")
                            ->success()
                            ->send();
                    }),
                static::makeCancelAction(),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (Pemesanan $record): void {
                        if ($record->ambulans && $record->status !== 'selesai') {
                            $record->ambulans->update(['status' => 'Tersedia']);
                        }

                        AuditLogService::log('DELETE_ORDER', 'Pemesanan', "Menghapus pesanan ambulans #{$record->kode_order}", auth()->id());
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->action(function (Collection $records): void {
                            foreach ($records as $record) {
                                if ($record->ambulans && $record->status !== 'selesai') {
                                    $record->ambulans->update(['status' => 'Tersedia']);
                                }

                                AuditLogService::log('DELETE_ORDER', 'Pemesanan', "Menghapus pesanan ambulans #{$record->kode_order}", auth()->id());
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
            'index' => Pages\ListPemesanans::route('/'),
            'create' => Pages\CreatePemesanan::route('/create'),
            'edit' => Pages\EditPemesanan::route('/{record}/edit'),
        ];
    }
}
