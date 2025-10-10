<?php

namespace App\Filament\Traits;

use App\Enums\GenreEnum;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait AutresInfosFormTrait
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
        return $schema
            ->components([
                \Filament\Schemas\Components\Section::make('Autres Informations')
                    ->icon(\Filament\Support\Icons\Heroicon::UserCircle)
                    ->iconSize(\Filament\Support\Enums\IconSize::TwoExtraLarge)
                    ->iconColor('danger')->columns(2)
                    ->components([
                        FusedGroup::make([
                            Select::make('indicatif')
                                ->options([
                                    '+228' => '+228 (Togo)',
                                    '+229' => '+229 (Bénin)',
                                ]),
                            TextInput::make('telephone')
                                ->label('Téléphone')
                                ->placeholder('(+228) 92407089')
                                ->columnSpan(2),
                        ])->columns(3)->label('Téléphone'),

                        Select::make('genre')
                            ->options(GenreEnum::class)
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('profession')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('nationalite')
                            ->required(),
                        TextInput::make('adresse')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('pays_residence')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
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
