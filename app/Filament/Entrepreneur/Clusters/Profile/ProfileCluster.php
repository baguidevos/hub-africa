<?php

namespace App\Filament\Entrepreneur\Clusters\Profile;

use App\Filament\Traits\AuthTrait\AccessEntrepreneurResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ProfileCluster extends Cluster
{
    use AccessEntrepreneurResourceTrait;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|\UnitEnum|null $navigationGroup = 'Compte';
}
