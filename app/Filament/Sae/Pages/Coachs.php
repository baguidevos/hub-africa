<?php

namespace App\Filament\Sae\Pages;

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
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class Coachs extends Page implements HasTable
{
    use AccessResourceTrait;
    use InteractsWithTable;

    protected string $view = 'filament.pages.coachs';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::UserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Gestion de projets';

    protected static ?int $navigationSort = -1;

    protected static ?string $breadcrumb = 'Liste des coachs de votre SAE';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Ajouter un coach')
                ->schema(
                    fn (Schema $schema) => CoachHelper::formConfigure($schema)
                )
                ->using(function (array $data) {
                    // Récupérer le TypeUser "Coach"
                    $typeUserCoach = \App\Models\TypeUser::where('libelle', \App\Enums\TypeUserEnum::Coach->value)->first();

                    // Ajouter les informations manquantes
                    $data['type_user_id'] = $typeUserCoach->id;
                    $data['sae_id'] = Auth::user()->sae_id;
                    $data['email_verified_at'] = now();
                    $data['conditions_utilisation'] = true;

                    // Créer l'utilisateur coach
                    return \App\Models\User::create($data);
                })
                ->successNotificationTitle('Coach ajouté avec succès')
                ->modalHeading('Ajouter un nouveau coach')
                ->modalDescription('Remplissez le formulaire pour créer un nouveau compte coach pour votre SAE')
                ->modalWidth('3xl'),
        ];
    }

    public function table(Table $table): Table
    {
        return CoachHelper::configure($table);
    }
}
