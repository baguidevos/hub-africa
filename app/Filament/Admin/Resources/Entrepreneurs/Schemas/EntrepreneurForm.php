<?php

namespace App\Filament\Admin\Resources\Entrepreneurs\Schemas;

use App\Enums\GenreEnum;
use App\Enums\IndicatifEnum;
use App\Enums\NationaliteEnum;
use App\Enums\PaysEnum;
use App\Enums\ProfessionEnum;
use App\Helper\CompoenentHelper;
use App\Models\Sae;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EntrepreneurForm
{

    public static function getEntrepreneurFormSchema(): array
    {
        return [
            ...self::getPersonalIformationsFields(2, 2),
            ...self::getAdditionalFields(),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::getEntrepreneurFormSchema());
    }


    public static function getPersonalIformationsFields(?int $column, ?int $colSpan): array
    {
        return [
            Section::make('Informations de connexion')
                ->icon(Heroicon::OutlinedUser)
                ->iconColor('info')
                ->components([
                    TextInput::make('nom')
                        ->label(__('Nom'))
                        ->required()
                        ->minLength(2)
                        ->maxLength(50)
                        ->validationMessages([
                            'required' => 'Le nom est obligatoire',
                            'min' => 'Le nom doit contenir au moins 2 caractères',
                            'max' => 'Le nom ne peut pas dépasser 50 caractères',
                        ]),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->minLength(2)
                        ->maxLength(50)
                        ->validationMessages([
                            'required' => 'Le prénom est obligatoire',
                            'min' => 'Le prénom doit contenir au moins 2 caractères',
                            'max' => 'Le prénom ne peut pas dépasser 50 caractères',
                        ]),
                    TextInput::make('email')
                        ->label(__('filament-panels::auth/pages/register.form.email.label'))
                        ->email()
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire'])
                        ->unique('users', 'email'),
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
                    Select::make('sae_provenance')
                        ->options(
                            fn() => Sae::query()->pluck('nom_sae', 'id')
                        )
                        ->required()
                        ->validationMessages(['required' => 'La SAE est obligatoire'])
                        ->searchable()


                ])->columns(2)
                ->columnSpan(2)
                ->skipRenderAfterStateUpdated(),

            Section::make('Informations personnelles supplémentaires')
                ->columns($column)
                ->columnSpanFull()
                ->icon(Heroicon::UserCircle)
                ->iconColor('primary')
                ->components([
                    Select::make('genre')
                        ->options(GenreEnum::class)
                        ->required(),
                    FusedGroup::make([
                        Select::make('indicatif')
                            ->options(IndicatifEnum::class)
                            ->searchable()
                            ->columnSpan(1)
                            ->default(IndicatifEnum::Togo),
                        TextInput::make('telephone')
                            ->placeholder('92407089')
                            ->columnSpan(2),
                    ])->columns(3)->label('Téléphone'),

                    Select::make('profession')
                        ->options(ProfessionEnum::class)
                        ->searchable()
                        ->live()
                        ->required()
                        ->validationMessages(['required' => 'La profession est obligatoire']),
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
                        ->searchable()
                        ->required()
                        ->validationMessages(['required' => 'La nationalité est obligatoire']),
                    TextInput::make('adresse')
                        ->required()
                        ->validationMessages(['required' => 'L\'adresse est obligatoire']),
                    Select::make('pays_residence')
                        ->options(PaysEnum::class)
                        ->searchable()
                        ->required()
                        ->validationMessages(['required' => 'Le pays de résidence est obligatoire']),
                ])
        ];
    }

    public static function getAdditionalFields(): array
    {
        return [
            Section::make('Informations supplémentaire')
                ->icon(Heroicon::InformationCircle)
                ->iconColor('danger')
                ->columns(2)
                ->components([
                    Grid::make(3)
                        ->components([
                            TextInput::make('niveau_etude'),
                            TextInput::make('statut_professionnel'),
                            TextInput::make('domaine_etude'),
                        ])->columnSpanFull(),
                    CompoenentHelper::getRichEditorComponent('passions'),
                    CompoenentHelper::getRichEditorComponent('realisations_personnelles'),
                    CompoenentHelper::getRichEditorComponent('motivation_projet'),
                    CompoenentHelper::getRichEditorComponent('plus_grande_faiblesse'),

                ])->columnSpanFull(),
        ];
    }


}
