<?php

namespace App\Filament\Traits;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

trait MotDePasseFormTrait
{
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getAuthenticatedUser(): Model|User
    {
        $guard = Filament::getAuthGuard();

        return Auth::guard($guard)->user();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Mot de passe')
                    ->icon(\Filament\Support\Icons\Heroicon::LockClosed)
                    ->iconSize(\Filament\Support\Enums\IconSize::TwoExtraLarge)
                    ->iconColor('warning')
                    ->components([
                        TextInput::make('current_password')
                            ->label('Ancien mot de passe')
                            ->password()
                            ->required()
                            ->currentPassword()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('password')
                            ->label('Nouveau mot de passe')
                            ->password()
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required()
                            ->rule(Password::default())
                            ->same('passwordConfirmation')
                            ->validationAttribute('nouveau mot de passe'),
                        TextInput::make('passwordConfirmation')
                            ->label('Confirmer le nouveau mot de passe')
                            ->password()
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required()
                            ->dehydrated(false),
                        ]),
                        $this->getFormActions(),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $user = $this->getAuthenticatedUser();

        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        Notification::make()
            ->title('Mot de passe mis à jour avec succès')
            ->success()
            ->send();

        $this->form->fill();
    }

    protected function getFormActions()
    {
        return
            Action::make('save')
                ->label('Sauvegarder les modifications')
                ->submit('save');
    }
}
