<?php

namespace App\Providers\Filament;

use App\Filament\Coachs\Auth\CoachRegister;
use App\Filament\Coachs\Pages\CoachDashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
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

class CoachsPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('coachs')
            ->path('coachs')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->spa(hasPrefetching: true)
            ->login()
            ->passwordReset()
            ->registrationRouteSlug('register')
            ->registration(CoachRegister::class)
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn(): string => view('components.panels.coachs.type_user')->render(),
            )
            ->databaseNotifications()
            ->databaseNotificationsPolling(null)
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn(): string => Blade::render('<livewire:type-sae-component />'),
                scopes: 'coachs'
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn(): string => view('filament.components.auth_links_modal')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE,
                fn(): string => view('filament.components.register_links_modal')->render(),
            )
            ->brandLogo(fn() => view('filament.coach.logo_view_coach'))
            ->favicon(fn() => asset('favicon.svg'))
            ->viteTheme('resources/css/filament/coachs/theme.css')
            ->discoverResources(in: app_path('Filament/Coachs/Resources'), for: 'App\Filament\Coachs\Resources')
            ->discoverPages(in: app_path('Filament/Coachs/Pages'), for: 'App\Filament\Coachs\Pages')
            ->discoverClusters(app_path('Filament/Coachs/Clusters'), 'App\Filament\Coachs\Clusters')
            ->pages([
                    //                Dashboard::class,
                CoachDashboard::class
            ])
            ->sidebarWidth(Auth::guest() ?? '0rem')
            ->discoverWidgets(in: app_path('Filament/Coachs/Widgets'), for: 'App\Filament\Coachs\Widgets')
            ->widgets([
                // AccountWidget::class,
//                FilamentInfoWidget::class,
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
            ->resourceEditPageRedirect('index')
            ->resourceCreatePageRedirect('index')
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
