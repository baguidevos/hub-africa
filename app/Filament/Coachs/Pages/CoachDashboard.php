<?php

namespace App\Filament\Coachs\Pages;

use Filament\Pages\Dashboard;
use Filament\Pages\Page;

class CoachDashboard extends Dashboard
{
    protected string $view = 'filament.coachs.pages.coach-dashboard';
    protected static ?string $title = 'Coach Dashboard';

    public static function canAccess(): bool
    {
        return !auth()->guest();
    }
}
