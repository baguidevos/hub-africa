<?php

namespace App\Filament\Admin\Clusters\Profile\Pages;

use App\Filament\Admin\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\CompteFormTrait;
use BackedEnum;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Compte extends Page
{
    // use InteractsWithForms;
    use CompteFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::User;

    protected static ?string $navigationLabel = 'Informations de compte';

    protected ?string $heading = 'Informations de compte';
}
