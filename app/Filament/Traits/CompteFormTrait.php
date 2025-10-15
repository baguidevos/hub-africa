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
                    self::getNameFielBaseOnAuthGuard(),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                    self::getEmailFielBaseOnAuthGuard(),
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
        $data = $this->form->getState();
        $this->getAuthenticatedUser()->update($data);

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

    protected static function getEmailFielBaseOnAuthGuard()
    {
        $user = Auth::user();
        $isEntrepreneur = $user instanceof \App\Models\Entrepreneur;
        $emailTextInput = TextInput::make('email')
            ->label(__('filament-panels::auth/pages/register.form.email.label'))
            ->email()
            ->required()
            ->validationMessages(['required' => 'Ce champ est obligatoire'])
            ->maxLength(255)
            ->unique(table: $isEntrepreneur ? 'entrepreneurs' : 'users', column: 'email', ignorable: $user);

        return $emailTextInput;
    }

    protected static function getNameFielBaseOnAuthGuard()
    {
        $user = Auth::user();
        $isEntrepreneur = $user instanceof \App\Models\Entrepreneur || $user instanceof \App\Models\Admin ;
        $emailTextInput = TextInput::make($isEntrepreneur ? 'nom' : 'name')
            ->label('Nom')
            ->required()
            ->validationMessages(['required' => 'Ce champ est obligatoire'])
            ->maxLength(255);

        return $emailTextInput;
    }
}
