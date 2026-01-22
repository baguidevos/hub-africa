<?php

namespace App\Filament\Partenaire\Clusters\Profile\Pages;

use App\Filament\Partenaire\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\CompteFormTrait;
use Filament\Pages\Page;

class Compte extends Page
{
    use CompteFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Informations de compte";

    protected ?string $heading = "Informations de compte";
}
