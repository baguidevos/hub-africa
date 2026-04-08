<?php

namespace App\Providers;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //        FilamentView::registerRenderHook(
        //            PanelsRenderHook::USER_MENU_BEFORE,
        //            fn() => view('components.type_user'),
        //        );
        FilamentView::registerRenderHook(
            PanelsRenderHook::FOOTER,
            fn (): View => \view('components.global_loader')
        );

        //        Model::unguard();
    }
}
