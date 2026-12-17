<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class MitraPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('mitra')
            ->path('mitra')
            ->login()
            ->profile(isSimple: false)
            ->authGuard('web')
            ->brandName('Ambulans Siaga · Mitra')
            ->favicon(fn (): string => asset('images/logo_ambulansiaga.png'))
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => [
                    50 => '#EDF6F8',
                    100 => '#D4EAEF',
                    200 => '#A9D4DF',
                    300 => '#78B7C6',
                    400 => '#3D9AB1',
                    500 => '#0A8AA9',
                    600 => '#077A97',
                    700 => '#095E70',
                    800 => '#074B5A',
                    900 => '#053A46',
                    950 => '#03252E',
                ],
            ])
            ->navigationItems([
                NavigationItem::make('Website Publik')
                    ->url('/', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(99),
            ])
            ->discoverResources(in: app_path('Filament/Mitra/Resources'), for: 'App\Filament\Mitra\Resources')
            ->discoverPages(in: app_path('Filament/Mitra/Pages'), for: 'App\Filament\Mitra\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Mitra/Widgets'), for: 'App\Filament\Mitra\Widgets')
            ->widgets([])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
