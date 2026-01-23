<?php

namespace App\Filament\Sae\Clusters\Blog;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class BlogCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Rédactions';
}
