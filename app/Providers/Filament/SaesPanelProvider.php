<?php

namespace App\Providers\Filament;

use App\Filament\Pages\DashBoardSae;
use App\Http\Middleware\RedirectToPanelMiddleware;
use App\Livewire\RegistrationForm;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Schemas\Components\Html;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\View\View;

class SaesPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        //        FilamentView::registerRenderHook(
        //            PanelsRenderHook::USER_MENU_BEFORE,
        //            fn (): string => view('components.type_user'),
        //        );

            FilamentView::registerRenderHook(
                PanelsRenderHook::SIDEBAR_NAV_START,
                fn (): string => Blade::render('<livewire:type-sae-component />'),
            );

        return $panel
            ->default()
            ->id('saes')
            ->path('saes')
            ->login()
            ->registration(RegistrationForm::class)
//            ->profile(isSimple: false)
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): View => \view('components.global_loader')
            )
            ->spa(hasPrefetching: true)
//            ->simplePageMaxContentWidth('2rem')
            ->colors([
                // 'primary' => Color::generatePalette('#FAF1F8'),
                'primary' => Color::generatePalette('#9AE600'),
                // 'primary' => Color::generatePalette('#FF2600'),
            ])
//            ->registrationRouteSlug()
            ->databaseNotifications()
//            ->databaseNotificationsPolling(10)
            ->brandLogo(fn () => view('filament.sae.logo_view_sae'))
            ->sidebarCollapsibleOnDesktop()
            ->viteTheme('resources/css/filament/saes/theme.css')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->discoverClusters(app_path('Filament/Clusters'), for: 'App\Filament\Clusters')
            ->pages([
                //    Dashboard::class,
                DashBoardSae::class,
            ])->sidebarWidth(Auth::guest() ?? '0rem')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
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
                RedirectToPanelMiddleware::class,
            ])
            ->resourceEditPageRedirect('index')
            ->resourceCreatePageRedirect('index')
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
