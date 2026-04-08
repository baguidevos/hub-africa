<?php

namespace App\Filament\Admin\Clusters\Projets;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class ProjetsCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static ?string $slug = 'projets-cluster';

    protected static ?string $navigationLabel = 'Projets';

    protected static ?int $navigationSort = 3;
}
