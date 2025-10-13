<?php

namespace App\Filament\Admin\Resources\Entrepreneurs\Schemas;

use App\Enums\GenreEnum;
use App\Helper\CompoenentHelper;
use App\Models\Sae;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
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
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
                    TextInput::make('prenom')
                        ->label(__('Prénom'))
                        ->required()
                        ->validationMessages(['required' => 'Ce champ est obligatoire']),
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
                    ->searchable()


                ])->columns(2)
                ->columnSpan(2)
                ->skipRenderAfterStateUpdated(),

            Section::make('Informations personnelles supplémentaires')
                ->columns($column)
                ->columnSpan($colSpan)
                ->icon(Heroicon::UserCircle)
                ->iconColor('primary')
                ->components([
//                        Select::make('user_id')
//                            ->relationship('user', 'name')
//                            ->required(),
//                    TextInput::make('nom')
//                        ->required(),
//                    TextInput::make('prenom')
//                        ->required(),
                    Select::make('genre')
                        ->options(GenreEnum::class)
                        ->required(),
                    FusedGroup::make([
                        Select::make('indicatif')
                            ->options([
                                '+228' => '+228 (Togo)',
                                '+229' => '+229 (Bénin)',
                            ])
                            ->columnSpan(1)
                            ->default('+228'),
                        TextInput::make('telephone')
                            ->placeholder('92407089')
                            ->columnSpan(2),
                    ])->columns(3)->label('Téléphone'),

                    TextInput::make('profession')
                        ->required(),
                    TextInput::make('nationalite')
                        ->required(),
                    TextInput::make('adresse')
                        ->required(),
                    TextInput::make('pays_residence')
                        ->required(),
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
