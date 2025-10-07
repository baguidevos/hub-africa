<?php

namespace App\Filament\Clusters\Profile;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ProfileCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static ?string $navigationLabel = "Profile";
    protected static ?string $slug = "profile-responsable";
    protected static string | \UnitEnum | null $navigationGroup = "Profile";
    protected static ?int $navigationSort = 30;


}
