<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RatingResource\Pages;
use App\Models\Rating;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class RatingResource extends Resource
{
    protected static ?string $model = Rating::class;

    protected static ?string $recordTitleAttribute = 'nama_pengirim';

    protected static ?string $slug = 'review-ulasan';

    protected static string | UnitEnum | null $navigationGroup = 'Operasional Darurat';

    protected static ?string $navigationLabel = 'Review & Ulasan';

    protected static ?string $modelLabel = 'Ulasan';

    protected static ?string $pluralModelLabel = 'Review & Ulasan';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-star';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $unreplied = static::getModel()::where('is_published', true)
            ->whereNotNull('ulasan')
            ->where(function (Builder $q) {
                $q->whereNull('admin_reply')->orWhere('admin_reply', '');
            })
            ->count();

        return $unreplied > 0 ? (string) $unreplied : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Ulasan Masyarakat')
                ->columns(3)
                ->schema([
                    TextInput::make('nama_pengirim')
                        ->label('Nama Pengirim')
                        ->maxLength(100),
                    TextInput::make('peran_pengirim')
                        ->label('Peran / Status')
                        ->maxLength(60),
                    TextInput::make('asal_kota')
                        ->label('Kota / Domisili')
                        ->maxLength(80),
                    Select::make('skor')
                        ->label('Rating Bintang')
                        ->options([
                            5 => '5 Bintang',
                            4 => '4 Bintang',
                            3 => '3 Bintang',
                            2 => '2 Bintang',
                            1 => '1 Bintang',
                        ])
                        ->required(),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Publik (/ulasan)')
                        ->default(true)
                        ->columnSpan(2),
                    Textarea::make('ulasan')
                        ->label('Isi Ulasan')
                        ->rows(3)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Balasan Resmi Admin (Gaya Play Store)')
                ->schema([
                    Textarea::make('admin_reply')
                        ->label('Balasan Admin Ambulans Siaga')
                        ->rows(3)
                        ->placeholder('Tulis tanggapan resmi atas ulasan masyarakat...')
                        ->maxLength(1000)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Ulasan Layanan')
                ->columns(3)
                ->schema([
                    TextEntry::make('nama_tampil')
                        ->label('Pengulas')
                        ->weight('bold'),
                    TextEntry::make('peran_tampil')
                        ->label('Peran & Kota'),
                    TextEntry::make('skor')
                        ->label('Rating')
                        ->badge()
                        ->formatStateUsing(fn ($state): string => "★ {$state} / 5")
                        ->color(fn ($state): string => (int) $state >= 4 ? 'success' : ((int) $state === 3 ? 'warning' : 'danger')),
                    TextEntry::make('pemesanan.kode_order')
                        ->label('Order Terkait (Terverifikasi)')
                        ->placeholder('Ulasan Publik'),
                    TextEntry::make('supir.user.name')
                        ->label('Supir / Pengemudi')
                        ->placeholder('-'),
                    IconEntry::make('is_published')
                        ->label('Tayang Publik')
                        ->boolean(),
                    TextEntry::make('ulasan')
                        ->label('Isi Ulasan')
                        ->columnSpanFull(),
                ]),

            Section::make('Tanggapan Admin')
                ->columns(2)
                ->schema([
                    TextEntry::make('admin_reply')
                        ->label('Balasan Admin')
                        ->placeholder('Belum ada balasan admin.')
                        ->columnSpanFull(),
                    TextEntry::make('replier.name')
                        ->label('Dibalas Oleh')
                        ->placeholder('-'),
                    TextEntry::make('replied_at')
                        ->label('Waktu Balas')
                        ->dateTime('d M Y H:i')
                        ->placeholder('-'),
                ]),
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['user', 'pemesanan', 'supir.user', 'replier']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('nama_tampil')
                    ->label('Pengulas')
                    ->weight('bold')
                    ->description(fn (Rating $record): string => $record->peran_tampil . ($record->pemesanan_id ? ' • Terverifikasi' : ''))
                    ->searchable(['nama_pengirim', 'ulasan']),
                TextColumn::make('skor')
                    ->label('Rating')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => "★ {$state}/5")
                    ->color(fn ($state): string => (int) $state >= 4 ? 'success' : ((int) $state === 3 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('ulasan')
                    ->label('Isi Ulasan')
                    ->limit(55)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('status_balasan')
                    ->label('Balasan Admin')
                    ->badge()
                    ->state(fn (Rating $record): string => filled($record->admin_reply) ? 'Sudah Dibalas' : 'Belum Dibalas')
                    ->color(fn (Rating $record): string => filled($record->admin_reply) ? 'success' : 'warning')
                    ->description(fn (Rating $record): ?string => filled($record->admin_reply) ? str($record->admin_reply)->limit(40) : null),
                IconColumn::make('is_published')
                    ->label('Tayang')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status_balasan')
                    ->label('Status Balasan')
                    ->options([
                        'unreplied' => 'Belum Dibalas Admin',
                        'replied' => 'Sudah Dibalas Admin',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return match ($data['value'] ?? null) {
                            'unreplied' => $query->where(fn (Builder $q) => $q->whereNull('admin_reply')->orWhere('admin_reply', '')),
                            'replied' => $query->whereNotNull('admin_reply')->where('admin_reply', '!=', ''),
                            default => $query,
                        };
                    }),
                SelectFilter::make('skor')
                    ->label('Rating Bintang')
                    ->options([
                        5 => '5 Bintang',
                        4 => '4 Bintang',
                        3 => '3 Bintang',
                        2 => '2 Bintang',
                        1 => '1 Bintang',
                    ]),
                TernaryFilter::make('is_published')
                    ->label('Status Publikasi')
                    ->trueLabel('Tayang di Web')
                    ->falseLabel('Disembunyikan (Moderasi)'),
            ])
            ->recordActions([
                Action::make('balas')
                    ->label(fn (Rating $record): string => filled($record->admin_reply) ? 'Edit Balasan' : 'Balas Ulasan')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('primary')
                    ->modalHeading(fn (Rating $record): string => "Balas Ulasan dari {$record->nama_tampil}")
                    ->modalDescription(fn (Rating $record): string => "★ {$record->skor}/5 — \"{$record->ulasan}\"")
                    ->schema([
                        Textarea::make('admin_reply')
                            ->label('Tanggapan Resmi Admin')
                            ->rows(4)
                            ->required()
                            ->maxLength(1000)
                            ->placeholder('Terima kasih atas ulasan Anda...'),
                    ])
                    ->fillForm(fn (Rating $record): array => ['admin_reply' => $record->admin_reply])
                    ->action(function (Rating $record, array $data): void {
                        $record->update([
                            'admin_reply' => trim($data['admin_reply']),
                            'replied_by' => auth()->id(),
                            'replied_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Balasan resmi berhasil disimpan dan tampil di halaman Ulasan.')
                            ->success()
                            ->send();
                    }),
                Action::make('togglePublish')
                    ->label(fn (Rating $record): string => $record->is_published ? 'Sembunyikan' : 'Tampilkan')
                    ->icon(fn (Rating $record): string => $record->is_published ? 'heroicon-o-eye-slash' : 'heroicon-o-eye')
                    ->color(fn (Rating $record): string => $record->is_published ? 'warning' : 'success')
                    ->action(function (Rating $record): void {
                        $nextState = ! $record->is_published;
                        $record->update(['is_published' => $nextState]);

                        Notification::make()
                            ->title($nextState ? 'Ulasan kembali ditampilkan ke publik.' : 'Ulasan disembunyikan dari publik.')
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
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
            'index' => Pages\ListRatings::route('/'),
            'edit' => Pages\EditRating::route('/{record}/edit'),
        ];
    }
}
