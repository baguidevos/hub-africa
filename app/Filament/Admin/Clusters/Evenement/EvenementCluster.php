<?php

namespace App\Filament\Admin\Clusters\Evenement;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class EvenementCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::AtSymbol;

    protected static string | \UnitEnum | null $navigationGroup = 'Rédactions';

}
