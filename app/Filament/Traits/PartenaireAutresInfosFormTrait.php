<?php

namespace App\Filament\Traits;

use App\Models\Partenaire;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait PartenaireAutresInfosFormTrait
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
                \Filament\Schemas\Components\Section::make('Autres Informations')
                    ->icon(\Filament\Support\Icons\Heroicon::InformationCircle)
                    ->iconSize(\Filament\Support\Enums\IconSize::TwoExtraLarge)
                    ->iconColor('success')->columns(2)
                    ->components([
                        TextInput::make('telephone')
                            ->label('Téléphone')
                            ->tel(),
                        TextInput::make('site_web')
                            ->label('Site Web')
                            ->url(),
                        TextInput::make('adresse')
                            ->label('Adresse')
                            ->columnSpanFull(),
                        TextInput::make('ville')
                            ->label('Ville'),
                        TextInput::make('pays')
                            ->label('Pays'),
                        TextInput::make('code_postal')
                            ->label('Code Postal'),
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
            ->title('Autres informations mises à jour')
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
