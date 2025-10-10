<?php

namespace App\Filament\Clusters\Profile\Pages;

use App\Filament\Clusters\Profile\ProfileCluster;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use App\Filament\Traits\MotDePasseFormTrait;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Support\Icons\Heroicon;

class MotDePasse extends Page
{
    // use InteractsWithForms;
    use MotDePasseFormTrait;

    protected string $view = 'filament.pages.profile-form';

    protected static string | BackedEnum | null $navigationIcon = HeroIcon::LockClosed;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::LockOpen;

    protected static ?string $cluster = ProfileCluster::class;
}
