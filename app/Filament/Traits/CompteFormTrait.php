<?php

namespace App\Filament\Traits;

use App\Models\Admin;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait CompteFormTrait
{
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getAuthenticatedUser()->attributesToArray());
    }

    protected function getAuthenticatedUser(): Model|User
    {

        $guard = Filament::getAuthGuard();

        return Auth::guard($guard)->user();
    }

    public function form(Schema $schema): Schema
    {

        return $schema->components([
            \Filament\Schemas\Components\Section::make('Informations de compte')
                ->schema([
                    $this->getNameFielBaseOnAuthGuard(),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                    $this->getEmailFielBaseOnAuthGuard(),
                ])
                ->icon(\Filament\Support\Icons\Heroicon::OutlinedUser)
                ->iconSize(\Filament\Support\Enums\IconSize::TwoExtraLarge)
                ->iconColor('info')
                ->columnSpanFull(),
            $this->getFormActions()
        ])
            ->statePath('data')
            ->model($this->getAuthenticatedUser());
    }

    public function save(): void
    {
        $user = $this->getAuthenticatedUser();
        $data = $this->form->getState();
        $user->update($data);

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

    protected function getEmailFielBaseOnAuthGuard()
    {
        /**
         * @var User
         */
        $user = $this->getAuthenticatedUser();
        $table = $user->getTable();

        $emailTextInput = TextInput::make('email')
            ->label(__('filament-panels::auth/pages/register.form.email.label'))
            ->email()
            ->required()
            ->validationMessages(['required' => 'Ce champ est obligatoire'])
            ->maxLength(255)
            ->unique(table: $table, column: 'email', ignorable: $user)
        ;

        return $emailTextInput;
    }

    protected function getNameFielBaseOnAuthGuard()
    {
        $user = $this->getAuthenticatedUser();
        $isEntrepreneur = $user instanceof \App\Models\Entrepreneur || $user instanceof \App\Models\Admin || $user instanceof \App\Models\Partenaire;
        $emailTextInput = TextInput::make($isEntrepreneur ? 'nom' : 'name')
            ->label('Nom')
            ->required()
            ->validationMessages(['required' => 'Ce champ est obligatoire'])
            ->maxLength(255);

        return $emailTextInput;
    }
}
