<?php

namespace App\Filament\Sae\Clusters\Profile\Pages;

use App\Filament\Sae\Clusters\Profile\ProfileCluster;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;

class AutresInfos extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.coachs.clusters.profile.pages.mot-de-passe';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::UserCircle;
    protected static ?int $navigationSort = 2;

    protected ?string $heading = "Autres informations personnelles";

    protected static ?string $navigationLabel = "Informations personnelles";

    protected static ?string $cluster = ProfileCluster::class;
}
