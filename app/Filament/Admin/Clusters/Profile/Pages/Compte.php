<?php

namespace App\Filament\Admin\Clusters\Profile\Pages;

use App\Filament\Admin\Clusters\Profile\ProfileCluster;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use App\Filament\Traits\CompteFormTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Icons\Heroicon;

class Compte extends Page
{
    // use InteractsWithForms;
    use CompteFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static ?string $cluster = ProfileCluster::class;

    protected static string | BackedEnum | null $navigationIcon = Heroicon::User;

    protected static ?string $navigationLabel = "Informations de compte";

    protected ?string $heading = "Informations de compte";
}
