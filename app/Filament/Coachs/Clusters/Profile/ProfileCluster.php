<?php

namespace App\Filament\Coachs\Clusters\Profile;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ProfileCluster extends Cluster
{
    use AccessResourceTrait;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Profile';

    protected static string|UnitEnum|null $navigationGroup = 'Profile';
}
