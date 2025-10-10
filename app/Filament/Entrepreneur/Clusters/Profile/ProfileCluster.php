<?php

namespace App\Filament\Entrepreneur\Clusters\Profile;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class ProfileCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
}
