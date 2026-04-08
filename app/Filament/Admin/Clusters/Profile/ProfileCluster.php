<?php

namespace App\Filament\Admin\Clusters\Profile;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ProfileCluster extends Cluster
{
    use AccessResourceTrait;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $navigationLabel = 'Profile';

    protected static ?string $slug = 'profile-responsable';

    protected static string|\UnitEnum|null $navigationGroup = 'Profile';

    protected static ?int $navigationSort = 30;
}
