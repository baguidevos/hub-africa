<?php

namespace App\Filament\Partenaire\Clusters\Profile\Pages;

use App\Filament\Partenaire\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\MotDePasseFormTrait;
use Filament\Pages\Page;

class MotDePasse extends Page
{
    use MotDePasseFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Mot de passe";

    protected ?string $heading = "Mot de passe";
}
