<?php

namespace App\Filament\Sae\Clusters\Profile\Pages;

use App\Filament\Sae\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\MotDePasseFormTrait;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Support\Icons\Heroicon;

class MotDePasse extends Page implements HasSchemas
{
    use InteractsWithSchemas;
    use MotDePasseFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static string|BackedEnum|null $navigationIcon = HeroIcon::LockClosed;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::LockOpen;

    protected static ?string $cluster = ProfileCluster::class;
}
