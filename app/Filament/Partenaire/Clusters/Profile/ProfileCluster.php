<?php

namespace App\Filament\Partenaire\Clusters\Profile;

use App\Filament\Traits\AuthTrait\AccessPartenaireResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ProfileCluster extends Cluster
{
    use AccessPartenaireResourceTrait;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|\UnitEnum|null $navigationGroup = 'Compte';
}
