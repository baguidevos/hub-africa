<?php

namespace App\Filament\Traits;

use App\Enums\GenreEnum;
use App\Enums\IndicatifEnum;
use App\Enums\NationaliteEnum;
use App\Enums\PaysEnum;
use App\Enums\ProfessionEnum;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait AutresInfosFormTrait
{
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getAuthenticatedUser()->attributesToArray());


        // dd($this->getAuthenticatedUser()->attributesToArray());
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
                                ->options(IndicatifEnum::class),
                            TextInput::make('telephone')
                                ->label('Téléphone')
                                ->placeholder('(+228) 92407089')
                                ->columnSpan(2),
                        ])->columns(3)->label('Téléphone'),

                        Select::make('genre')
                            ->options(GenreEnum::class)
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        Select::make('profession')
                            ->options(ProfessionEnum::class)
                            ->live()
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        TextInput::make('autre_profession')
                            ->label('Précisez votre profession')
                            ->hiddenJs(<<<'Js'
$get('profession') !== 'Autre'
Js
                            )
                            ->required(fn(Get $get) => $get('profession') === 'Autre')
                            ->validationMessages(['required' => 'Veuillez préciser votre profession']),
                        Select::make('nationalite')
                            ->options(NationaliteEnum::class)
                            ->required(),
                        TextInput::make('adresse')
                            ->required()
                            ->validationMessages(['required' => 'Ce champ est obligatoire']),
                        Select::make('pays_residence')
                            ->options(PaysEnum::class)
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

        if ($data['profession'] === 'Autre' && isset($data['autre_profession'])) {
            $data['profession'] = $data['autre_profession'];
        }
        unset($data['autre_profession']);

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
