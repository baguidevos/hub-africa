<?php

namespace App\Filament\Entrepreneur\Clusters\Profile\Pages;

use App\Filament\Entrepreneur\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\CompteFormTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;

class Compte extends Page
{
    // use InteractsWithForms;
    use CompteFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Informations de compte";

    protected ?string $heading = "Informations de compte";
}
