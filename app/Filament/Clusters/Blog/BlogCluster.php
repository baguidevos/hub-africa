<?php

namespace App\Filament\Clusters\Blog;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class BlogCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Rédactions';
}
