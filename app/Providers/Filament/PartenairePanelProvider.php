<?php

namespace App\Providers\Filament;

use App\Filament\Partenaire\Auth\PartenaireRegister;
use App\Filament\Partenaire\Widgets\PartenaireStatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PartenairePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('partenaire')
            ->path('partenaire')
            ->authGuard('partenaire')
            ->colors([
                'primary' => Color::Cyan,
            ])
            ->spa()
            ->brandLogo(fn() => asset('images/koworkers.png'))
            ->brandLogoHeight('4rem')
            ->navigationGroups([
                'Ressources',
                'Compte'
            ])
            ->login()
            ->passwordReset()
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn(): string => view('filament.components.auth_links_modal')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE,
                fn(): string => view('filament.components.register_links_modal')->render(),
            )
            ->favicon(fn() => asset('favicon.svg'))
            ->databaseNotificationsPolling(null)
            ->registration(PartenaireRegister::class)
            ->renderHook(
                \Filament\View\PanelsRenderHook::USER_MENU_BEFORE,
                fn(): string => view('components.panels.partenaire.type_user')->render(),
            )
            ->discoverResources(in: app_path('Filament/Partenaire/Resources'), for: 'App\Filament\Partenaire\Resources')
            ->discoverPages(in: app_path('Filament/Partenaire/Pages'), for: 'App\Filament\Partenaire\Pages')
            ->viteTheme('resources/css/filament/partenaire/theme.css')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Partenaire/Widgets'), for: 'App\Filament\Partenaire\Widgets')
            ->discoverClusters(in: app_path('Filament/Partenaire/Clusters'), for: 'App\Filament\Partenaire\Clusters')
            ->widgets([
                PartenaireStatsOverview::class,
                AccountWidget::class,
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
