<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard;
use Filament\Pages\Page;

class DashBoardSae extends Dashboard
{
//    protected string $view = 'filament.pages.dash-board-sae';
    public static function canAccess(): bool
    {
        return !auth()->guest();
    }
}
