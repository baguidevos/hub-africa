<?php

namespace App\Providers\Filament;

use App\Filament\Sae\Pages\DashBoardSae;
use App\Http\Middleware\RedirectToPanelMiddleware;
use App\Livewire\RegistrationForm;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SaesPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {

        return $panel
            ->default()
            ->id('saes')
            ->path('saes')
            ->login()
            ->registration(RegistrationForm::class)
            ->passwordReset()
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('components.panels.saes.type_user')->render(),
            )
            //            ->profile(isSimple: false)
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): string => Blade::render('<livewire:type-sae-component />')
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => view('filament.components.auth_links_modal')->render(),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_REGISTER_FORM_BEFORE,
                fn (): string => view('filament.components.register_links_modal')->render(),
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
            ->databaseNotificationsPolling(null)
            ->brandLogo(fn () => view('filament.sae.logo_view_sae'))
            ->favicon(fn () => asset('favicon.svg'))
            ->sidebarCollapsibleOnDesktop()
            ->sidebarFullyCollapsibleOnDesktop()
            ->navigationGroups([
                'Appels a candidature',
                'Gestion de projets',
                'Documentation',
                'Formations',
                'Rédactions',
                'Structure',
                'Profile',
            ])
            ->viteTheme([
                'resources/css/filament/saes/theme.css',
                'resources/js/sidebar.js',
            ])
            ->discoverResources(in: app_path('Filament/Sae/Resources'), for: 'App\Filament\Sae\Resources')
            ->discoverPages(in: app_path('Filament/Sae/Pages'), for: 'App\Filament\Sae\Pages')
            ->discoverClusters(app_path('Filament/Sae/Clusters'), for: 'App\Filament\Sae\Clusters')
            ->pages([
                //    Dashboard::class,
                DashBoardSae::class,
            ])->sidebarWidth(Auth::guest() ?? '0rem')
            ->discoverWidgets(in: app_path('Filament/Sae/Widgets'), for: 'App\Filament\Sae\Widgets')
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
