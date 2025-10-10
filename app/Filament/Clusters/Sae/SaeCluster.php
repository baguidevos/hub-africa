<?php

namespace App\Filament\Clusters\Sae;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class SaeCluster extends Cluster
{
    use AccessResourceTrait;
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = "Ma Structure";
    protected static ?string $slug = "ma-structure";
    protected static string | \UnitEnum | null $navigationGroup = "Structure";
    protected static ?int $navigationSort = 30;
}
