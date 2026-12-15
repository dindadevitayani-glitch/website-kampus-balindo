<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\StatistikKampusWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('LPKS Balindo Paradiso')
            ->brandLogo(asset('images/photos/logo-balindo.png'))
            ->darkModeBrandLogo(asset('img/photos/logo-balindo.png'))
            ->brandLogoHeight('2.5rem')
            ->colors([
                'primary' => Color::Amber,
            ])
            // 1. Scan folder utama Filament Resources
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')

            // 2. Scan sub-folder Testimonials
            ->discoverResources(in: app_path('Filament/Resources/Testimonials'), for: 'App\\Filament\\Resources\\Testimonials')

            // 3. Scan sub-folder Partners
            ->discoverResources(in: app_path('Filament/Resources/Partners'), for: 'App\\Filament\\Resources\\Partners')

            // 4. Scan Halaman Otomatis
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')

            // 5. Daftar halaman manual
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                StatistikKampusWidget::class,
            ])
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