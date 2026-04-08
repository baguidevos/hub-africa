<?php

namespace App\Filament\Admin\Clusters\Accompagnement;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;

class AccompagnementCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Accompagnement';

    protected static ?int $navigationSort = 2;
}
