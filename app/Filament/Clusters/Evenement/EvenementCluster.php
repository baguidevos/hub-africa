<?php

namespace App\Filament\Clusters\Evenement;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class EvenementCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::AtSymbol;

    protected static string | \UnitEnum | null $navigationGroup = 'Rédactions';

}
