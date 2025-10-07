<?php

namespace App\Filament\Entrepreneur\Clusters\Profile;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class ProfileCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Identification;

    protected static ?string $navigationLabel = 'Profile';

    protected static string|UnitEnum|null $navigationGroup = 'Profile';

    public static function canAccess(): bool
    {
        return !Auth::guard('entrepreneur')->guest();
    }

    protected static ?int $navigationSort = 20;
}
