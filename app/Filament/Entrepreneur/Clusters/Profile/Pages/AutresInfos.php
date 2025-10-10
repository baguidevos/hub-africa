<?php

namespace App\Filament\Entrepreneur\Clusters\Profile\Pages;

use App\Filament\Entrepreneur\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\AutresInfosFormTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;

class AutresInfos extends Page
{
    // use InteractsWithForms;
    use AutresInfosFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?int $navigationSort = 2;

    protected ?string $heading = "Autres informations personnelles";

    protected static ?string $navigationLabel = "Informations personnelles";

    protected static ?string $cluster = ProfileCluster::class;
}
