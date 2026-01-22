<?php

namespace App\Filament\Partenaire\Clusters\Profile\Pages;

use App\Filament\Partenaire\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\PartenaireAutresInfosFormTrait;
use Filament\Pages\Page;

class AutresInfos extends Page
{
    use PartenaireAutresInfosFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static ?string $navigationLabel = "Autres informations";

    protected ?string $heading = "Autres informations";
}
