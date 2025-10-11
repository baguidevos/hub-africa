<?php

namespace App\Filament\Entrepreneur\Pages;

use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class EntrepreneurDashboard extends Dashboard
{
    use AccessEntrepreneurResourceTrait;
    protected string $view = 'filament.entrepreneur.pages.entrepreneur-dashboard';
}
