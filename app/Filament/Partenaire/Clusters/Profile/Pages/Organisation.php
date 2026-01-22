<?php

namespace App\Filament\Partenaire\Clusters\Profile\Pages;

use App\Filament\Partenaire\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\PartenaireOrganisationFormTrait;
use Filament\Pages\Page;

class Organisation extends Page
{
    use PartenaireOrganisationFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Organisation";

    protected ?string $heading = "Informations sur l'organisation";
}
