<?php

namespace App\Filament\Pages;

use App\Filament\Traits\AuthTrait\AccessResourceTrait;
use App\Helper\Resources\Schemas\CoachHelper;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use UnitEnum;

class Coachs extends Page implements HasTable
{

    use AccessResourceTrait;

    use InteractsWithTable;
    protected string $view = 'filament.pages.coachs';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::UserGroup;

    protected static string | UnitEnum | null $navigationGroup = 'Gestion de projets';

    protected static ?string $breadcrumb = "Liste des coachs de votre SAE";

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter un coach')
            ->schema(
                fn(Schema $schema) => CoachHelper::formConfigure($schema)
            )
        ];
    }

    public function table(Table $table) : Table
    {
        return CoachHelper::configure($table);
    }
}
