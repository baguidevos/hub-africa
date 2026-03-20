<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Widgets\StatsTest;
use App\Filament\Entrepreneur\Auth\EntrepreneurRegister;
use App\Filament\Entrepreneur\Pages\EntrepreneurDashboard;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use App\Http\Middleware\EnsureFormCompleted;

class EntrepreneurPanelProvider extends PanelProvider
{
    public function boot()
    {
        FilamentColor::register([
            'roseperso' => Color::hex('#E44CBC'),
            // autres couleurs personnalisées
        ]);
    }

    public function panel(Panel $panel): Panel
    {


        return $panel
            ->id('entrepreneur')
            ->path('entrepreneur')
            ->spa(hasPrefetching: true)
            ->spaUrlExceptions([
                '*/entrepreneur/livrable-projets/*',
            ])
            ->colors([
                'primary' => Color::Purple,
            ])
            ->authGuard('entrepreneur')
            ->login()
            ->passwordReset()
            ->registration(EntrepreneurRegister::class)
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn(): string => view('components.panels.entrepreneur.type_user')->render(),
            )
            ->databaseNotifications()
            ->databaseNotificationsPolling(null)
            ->favicon(fn() => asset('favicon.svg'))
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn(): string => Blade::render('<livewire:type-sae-component />')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn(): string => view('filament.components.auth_links_modal')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE,
                fn(): string => view('filament.components.register_links_modal')->render(),
            )
            ->brandLogo(fn() => view('filament.entrepreneur.logo_view_entrepreneur'))
            ->viteTheme('resources/css/filament/entrepreneur/theme.css')
            ->sidebarWidth(Auth::guest() ?? '0rem')
            ->discoverResources(in: app_path('Filament/Entrepreneur/Resources'), for: 'App\Filament\Entrepreneur\Resources')
            ->discoverPages(in: app_path('Filament/Entrepreneur/Pages'), for: 'App\Filament\Entrepreneur\Pages')
            ->pages([
                    //                Dashboard::class,
                EntrepreneurDashboard::class,
            ])
            ->resourceEditPageRedirect('index')
            ->resourceCreatePageRedirect('index')
            ->discoverWidgets(in: app_path('Filament/Entrepreneur/Widgets'), for: 'App\Filament\Entrepreneur\Widgets')
            ->discoverClusters(app_path('Filament/Entrepreneur/Clusters'), 'App\Filament\Entrepreneur\Clusters')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
                // StatsTest::class,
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
                EnsureFormCompleted::class,
            ]);
    }
}
