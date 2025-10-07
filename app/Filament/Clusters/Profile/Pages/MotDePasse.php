<?php

namespace App\Filament\Clusters\Profile\Pages;

use App\Filament\Clusters\Profile\ProfileCluster;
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
    use InteractsWithSchemas;

    protected string $view = 'filament.coachs.clusters.profile.pages.mot-de-passe';

    protected static string | BackedEnum | null $navigationIcon = HeroIcon::LockClosed;
    protected static string | BackedEnum | null $activeNavigationIcon = Heroicon::LockOpen;

    public ?array $data = [];

    protected static ?string $cluster = ProfileCluster::class;


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Mot de passe')
                    ->icon(Heroicon::LockClosed)
                    ->iconSize(IconSize::TwoExtraLarge)
                    ->iconColor('warning')
                    ->components([
                        TextInput::make('current_password')
                            ->currentPassword()
                            ->label('Mot de passe ancien')
                            ->validationMessages(['required' => 'Ce champ est obligatoire'])
                            ->required(),
                        TextInput::make('password')
                            ->label(__('filament-panels::auth/pages/register.form.password.label'))
                            ->password()
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire'])
                            ->rule(Password::default())
                            ->showAllValidationMessages()
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->same('passwordConfirmation')
                            ->validationAttribute(__('filament-panels::auth/pages/register.form.password.validation_attribute')),
                        TextInput::make('passwordConfirmation')
                            ->label(__('filament-panels::auth/pages/register.form.password_confirmation.label'))
                            ->password()
                            ->revealable(filament()->arePasswordsRevealable())
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire'])
                            ->dehydrated(false),
                        $this->sauvegarder()
                    ])
            ])
            ->statePath('data')
            ->record(Auth::user());
    }

    public function mount(): void
    {
        $this->form->fill(Auth::user()->attributesToArray());
    }

    public function sauvegarder()
    {
        return Action::make('Sauvegarder')
            ->action(function () {
                $data = $this->form->getState();
                dd($this->data);
            });
    }

}
