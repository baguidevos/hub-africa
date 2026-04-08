<?php

namespace App\Http\Middleware;

use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;

class RedirectToPanelMiddleware
{
    public function handle(Request $request, Closure $next)
    {

        //        dd(Filament::getId());
        if (Filament::getId() == 'seas') {
            if (\Auth::guest()) {
                //                redirect()->to_route('filament.saes.login');
            }
        }

        return $next($request);
    }
}
