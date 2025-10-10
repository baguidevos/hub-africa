<?php

namespace App\Filament\Entrepreneur\Clusters\Profile\Pages;

use App\Filament\Entrepreneur\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\MotDePasseFormTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;

class MotDePasse extends Page
{
    // use InteractsWithForms;
    use MotDePasseFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;
}
