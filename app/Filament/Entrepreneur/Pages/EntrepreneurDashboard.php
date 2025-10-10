<?php

namespace App\Filament\Entrepreneur\Pages;

use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class EntrepreneurDashboard extends Dashboard
{
    use AccessResourceTrait;
    protected string $view = 'filament.entrepreneur.pages.entrepreneur-dashboard';
}
