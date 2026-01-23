<?php

namespace App\Filament\Sae\Clusters\Sae\Pages;

use App\Filament\Sae\Clusters\Sae\SaeCluster;
use App\Livewire\RegistrationForm;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;

class SaeInformations extends Page
{
    protected string $view = 'filament.clusters.sae.pages.sae-informations';

    protected static ?string $cluster = SaeCluster::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::LightBulb;

    protected static ?int $navigationSort = 2;

    protected ?string $heading = 'Informations sur votre structure';

    protected static ?string $navigationLabel = 'Votre structure';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getAuthenticatedUser()->sae->attributesToArray());
    }

    protected function getAuthenticatedUser()
    {

        $user = Auth::user()->load('sae');

        return $user;
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(
            RegistrationForm::getSaeSchema(),

        )->statePath('data')
            ->model($this->getAuthenticatedUser()->sae);
    }


    public function save(): void
    {
        $sae = $this->getAuthenticatedUser()->sae;
        $data = $this->form->getState();
        if (!isset($data['logo'])) {
            Notification::make()
                ->title('Fichier manquant ')
                ->danger()
                ->send();
            return;
        }
        $sae->update($data);
        $sae->typeSaes()->sync($data['type_sae_id']);


        Notification::make()
            ->title('Informations mises à jour')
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
