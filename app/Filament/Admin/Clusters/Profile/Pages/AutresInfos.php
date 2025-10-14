<?php

namespace App\Filament\Admin\Clusters\Profile\Pages;

use App\Enums\GenreEnum;
use App\Filament\Admin\Clusters\Profile\ProfileCluster;
use App\Filament\Traits\AutresInfosFormTrait;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class AutresInfos extends Page implements HasSchemas
{
    use InteractsWithSchemas, AutresInfosFormTrait;

    protected string $view = 'filament.coachs.clusters.profile.pages.mot-de-passe';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::UserCircle;
    protected static ?int $navigationSort = 2;

    protected ?string $heading = "Autres informations personnelles";

    protected static ?string $navigationLabel = "Informations personnelles";

    protected static ?string $cluster = ProfileCluster::class;
}
