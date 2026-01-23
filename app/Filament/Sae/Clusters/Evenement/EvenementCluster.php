<?php

namespace App\Filament\Sae\Clusters\Evenement;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class EvenementCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::AtSymbol;

    protected static string | \UnitEnum | null $navigationGroup = 'Rédactions';

}
