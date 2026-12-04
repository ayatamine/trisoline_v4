<?php

namespace App\Providers\Filament;

use Storage;
use Filament\Pages\Dashboard;
use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use App\Livewire\Login;
use App\Models\Setting;
use Filament\PanelProvider;
use Filament\Navigation\MenuItem;
use Filament\Support\Colors\Color;
use App\Http\Middleware\Localization;
use App\Filament\Pages\PaymentPartitions;
use Filament\Http\Middleware\Authenticate;
use Filament\FontProviders\GoogleFontProvider;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use App\Filament\Client\Widgets\ClientStatOverview;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

class ClientPanelProvider extends PanelProvider
{

    public function panel(Panel $panel): Panel
    {

        return $panel
            ->id('client')
            ->path('client')
            ->login(Login::class)
            ->brandLogo(fn () => ($logo = Setting::first()?->app_logo) && Storage::exists($logo) ? Storage::url($logo) : asset('logo.png'))
            ->brandLogoHeight('65px')
            ->favicon(fn () => ($favicon = Setting::first()?->favicon) && Storage::exists($favicon) ? Storage::url($favicon) : asset('favicon.ico'))
            // ->font('Noto Kufi Arabic' , provider: GoogleFontProvider::class)
            ->registration()
            ->emailVerification()
            ->profile()
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => Color::Blue,
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label(trans('dash.change_language'))
                    ->url(fn (): string => route('change_locale',['locale'=>app()->getLocale() == "ar" ? "en" : "ar"]))
                    ->icon('icon-language'),

                // ...
            ])
            ->discoverResources(in: app_path('Filament/Client/Resources'), for: 'App\\Filament\\Client\\Resources')
            ->discoverPages(in: app_path('Filament/Client/Pages'), for: 'App\\Filament\\Client\\Pages')
            ->pages([
                Dashboard::class,
                PaymentPartitions::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Client/Widgets'), for: 'App\\Filament\\Client\\Widgets')
            ->widgets([
                ClientStatOverview::class,
                // Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                'is_client',
                Localization::class
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->viteTheme(['resources/css/app.css','resources/css/filament/client/theme.css'])
            ->plugins([
                FilamentApexChartsPlugin::make(),
            ])
            ->databaseNotifications();
    }
}
