<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Auth\AdminRegistrationForm;
use App\Http\Middleware\RedirectToPanelMiddleware;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('admin')
            ->path('admin')
            ->spa(hasPrefetching: true)
            ->colors([
                'primary' => Color::generatePalette('#030118'),
                'info' => Color::generatePalette('#024A43'),
            ])
            ->login(\App\Filament\Admin\Auth\AdminLogin::class)
            ->registration(AdminRegistrationForm::class)
            ->passwordReset()
            ->renderHook(
                \Filament\View\PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('components.panels.admin.type_user')->render(),
            )
            ->authGuard('admin')
            //            ->registration()
            ->brandLogo(fn () => view('logo_views.logo_view_admin'))
            ->favicon(fn () => asset('favicon.svg'))
            ->viteTheme([
                'resources/css/filament/admin/theme.css',
                'resources/js/sidebar.js',
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->discoverClusters(in: app_path('Filament/Admin/Clusters'), for: 'App\Filament\Admin\Clusters')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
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
                //                RedirectToPanelMiddleware::class

            ])
            ->resourceEditPageRedirect('index')
            ->resourceCreatePageRedirect('index')
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                \Filament\Tables\View\TablesRenderHook::TOOLBAR_GROUPING_SELECTOR_AFTER,
                fn (): string => \Illuminate\Support\Facades\Blade::render('@livewire(\'currency-selector\')'),
                scopes: \App\Filament\Admin\Resources\Projets\Pages\ListProjets::class,
            );
    }
}
