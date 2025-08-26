<?php

namespace App\Filament\Entrepreneur\Pages;

use Filament\Pages\Dashboard;
use Filament\Pages\Page;

class EntrepreneurDashboard extends Dashboard
{
    protected string $view = 'filament.entrepreneur.pages.entrepreneur-dashboard';
    public static function canAccess(): bool
    {
        return !auth()->guest();
    }
}
