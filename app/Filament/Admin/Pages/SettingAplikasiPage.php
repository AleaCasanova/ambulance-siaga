<?php

namespace App\Filament\Admin\Pages;

use App\Models\SettingAplikasi;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class SettingAplikasiPage extends Page
{
    protected static ?string $slug = 'pengaturan-aplikasi';

    protected static string | UnitEnum | null $navigationGroup = 'Sistem & Audit';

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Pengaturan Aplikasi';

    protected static ?string $title = 'Pengaturan Aplikasi';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.admin.pages.setting-aplikasi';

    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'nama_organisasi' => SettingAplikasi::getVal('nama_organisasi', 'Ambulans Siaga'),
            'telepon_darurat' => SettingAplikasi::getVal('telepon_darurat', '0812-3456-7890'),
            'email_organisasi' => SettingAplikasi::getVal('email_organisasi', 'info@ambulansiaga.org'),
            'jam_operasional' => SettingAplikasi::getVal('jam_operasional', '24 Jam Siaga Darurat'),
            'alamat_kantor' => SettingAplikasi::getVal('alamat_kantor', 'Pusat Koordinasi Layanan Ambulans Siaga'),
            'default_lat' => (string) SettingAplikasi::getVal('default_lat', '-7.7188'),
            'default_lng' => (string) SettingAplikasi::getVal('default_lng', '109.0159'),
            'tentang_gsc' => SettingAplikasi::getVal('tentang_gsc', 'Ambulans Siaga adalah platform tanggap darurat terpadu 24 jam yang menghubungkan armada ambulans lintas-mitra untuk melayani evakuasi medis, rujukan, dan gawat darurat secara cepat dan transparan.'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas & Kontak Organisasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nama_organisasi')
                            ->label('Nama Organisasi / Platform')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('telepon_darurat')
                            ->label('Telepon Hotline Darurat')
                            ->required()
                            ->maxLength(30),
                        TextInput::make('email_organisasi')
                            ->label('Email Resmi')
                            ->email()
                            ->required()
                            ->maxLength(100),
                        TextInput::make('jam_operasional')
                            ->label('Jam Operasional')
                            ->required()
                            ->maxLength(100),
                        Textarea::make('alamat_kantor')
                            ->label('Alamat Kantor / Sekretariat')
                            ->required()
                            ->maxLength(255)
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('tentang_gsc')
                            ->label('Deskripsi Sistem Ambulans Siaga')
                            ->maxLength(1000)
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Koordinat Default Peta')
                    ->columns(2)
                    ->schema([
                        TextInput::make('default_lat')
                            ->label('Default Latitude')
                            ->numeric()
                            ->required()
                            ->step('any'),
                        TextInput::make('default_lng')
                            ->label('Default Longitude')
                            ->numeric()
                            ->required()
                            ->step('any'),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('resetKoordinat')
                ->label('Reset Koordinat Default')
                ->icon('heroicon-o-map-pin')
                ->color('gray')
                ->action(function (): void {
                    $this->form->fill([
                        ...($this->data ?? []),
                        'default_lat' => '-7.7188',
                        'default_lng' => '109.0159',
                    ]);

                    Notification::make()
                        ->title('Koordinat telah direset ke titik pusat layanan default.')
                        ->info()
                        ->send();
                }),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        SettingAplikasi::setVal('nama_organisasi', $state['nama_organisasi'], 'string', 'Nama organisasi');
        SettingAplikasi::setVal('telepon_darurat', $state['telepon_darurat'], 'string', 'Hotline darurat');
        SettingAplikasi::setVal('email_organisasi', $state['email_organisasi'], 'string', 'Email organisasi');
        SettingAplikasi::setVal('jam_operasional', $state['jam_operasional'], 'string', 'Jam operasional layanan ambulans mitra');
        SettingAplikasi::setVal('alamat_kantor', $state['alamat_kantor'], 'string', 'Alamat kantor sekretariat');
        SettingAplikasi::setVal('default_lat', $state['default_lat'], 'string', 'Default latitude peta wilayah layanan');
        SettingAplikasi::setVal('default_lng', $state['default_lng'], 'string', 'Default longitude peta wilayah layanan');
        SettingAplikasi::setVal('tentang_gsc', $state['tentang_gsc'] ?? '', 'text', 'Deskripsi Sistem Ambulans Siaga');

        Notification::make()
            ->title('Konfigurasi sistem Ambulans Siaga berhasil disimpan.')
            ->success()
            ->send();
    }
}
