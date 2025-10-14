<?php

namespace App\Filament\Admin\Clusters\Profile\Pages;

use App\Filament\Admin\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\MotDePasseFormTrait;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MotDePasse extends Page implements HasSchemas
{
    use InteractsWithSchemas, MotDePasseFormTrait;

    protected string $view = 'filament.coachs.clusters.profile.pages.mot-de-passe';

    protected static string | BackedEnum | null $navigationIcon = HeroIcon::LockClosed;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::LockOpen;

    protected static ?string $cluster = ProfileCluster::class;
}
