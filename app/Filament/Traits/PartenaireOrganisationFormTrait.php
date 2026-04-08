<?php

namespace App\Filament\Traits;

use App\Models\Partenaire;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait PartenaireOrganisationFormTrait
{
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getAuthenticatedUser()->attributesToArray());
    }

    protected function getAuthenticatedUser(): Model|Partenaire
    {
        $guard = Filament::getAuthGuard();

        return Auth::guard($guard)->user();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Organisation')
                    ->icon(\Filament\Support\Icons\Heroicon::BuildingOffice)
                    ->iconSize(\Filament\Support\Enums\IconSize::TwoExtraLarge)
                    ->iconColor('primary')->columns(2)
                    ->components([
                        TextInput::make('entreprise')
                            ->label('Entreprise / Organisation'),
                        TextInput::make('poste')
                            ->label('Poste / Fonction'),
                        Select::make('type_partenaire')
                            ->label('Type de partenaire')
                            ->placeholder('ex: Investisseur, Incubateur, Mentor')
                            ->options(
                                [
                                    'investisseur' => 'Investisseur',
                                    'incubateur' => 'Incubateur',
                                    'accelerateur' => 'Accélérateur',
                                    'mentor' => 'Mentor',
                                    'organisation' => 'Organisation',
                                    'autre' => 'Autre',
                                ]
                            ),
                        TextInput::make('secteur_activite')
                            ->label('Secteur d\'activité'),
                        Textarea::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                        FileUpload::make('logo')
                            ->label('Logo de l\'organisation')
                            ->image()
                            ->directory('partenaires/logos')
                            ->columnSpanFull(),
                    ]),
                $this->getFormActions(),
            ])
            ->statePath('data')
            ->model($this->getAuthenticatedUser());
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $this->getAuthenticatedUser()->update($data);

        Notification::make()
            ->title('Informations d\'organisation mises à jour')
            ->success()
            ->send();
    }

    protected function getFormActions()
    {
        return
            Action::make('save')
                ->label('Sauvegarder les modifications')
                ->submit('save');
    }
}
