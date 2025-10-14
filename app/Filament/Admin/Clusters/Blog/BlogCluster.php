<?php

namespace App\Filament\Admin\Clusters\Blog;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class BlogCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::PencilSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Rédactions';
}
