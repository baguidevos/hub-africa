<?php

namespace App\Filament\Coachs\Pages;

use Filament\Pages\Dashboard;
use Filament\Pages\Page;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class CoachDashboard extends Dashboard
{
    use AccessResourceTrait;
    protected string $view = 'filament.coachs.pages.coach-dashboard';
}
