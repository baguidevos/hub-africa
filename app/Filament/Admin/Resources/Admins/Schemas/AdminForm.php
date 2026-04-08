<?php

namespace App\Filament\Admin\Resources\Admins\Schemas;

use App\Enums\AdminEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\FusedGroup;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations personnelles')
                    ->schema([
                        TextInput::make('nom')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('prenom')
                            ->label('Prénom')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        //                        DateTimePicker::make('email_verified_at')
                        //                            ->label('Email vérifié le')
                        //                            ->native(false),
                    ])
                    ->columns(2),

                FusedGroup::make([
                    Select::make('indicatif')
                        ->label('Indicatif pays')
                        ->options([
                            '+228' => '+228 (Togo)',
                            '+33' => '+33 (France)',
                            '+221' => '+221 (Sénégal)',
                            '+225' => '+225 (Côte d\'Ivoire)',
                            '+229' => '+229 (Bénin)',
                            '+226' => '+226 (Burkina Faso)',
                            '+223' => '+223 (Mali)',
                            '+227' => '+227 (Niger)',
                            '+224' => '+224 (Guinée)',
                            '+1' => '+1 (USA/Canada)',
                            '+44' => '+44 (Royaume-Uni)',
                        ])
                        ->default('+228')
                        ->required(),

                    TextInput::make('telephone')
                        ->label('Téléphone')
                        ->tel()
                        ->maxLength(20),
                ])
                    ->label('Contact')
                    ->markAsRequired(),

                Section::make('Rôle et permissions')
                    ->schema([
                        Select::make('role')
                            ->label('Rôle')
                            ->options(AdminEnum::class)
                            ->searchable(),

                        Toggle::make('is_active')
                            ->label('Compte actif')
                            ->default(true),

                        Toggle::make('statut_approbation')
                            ->label('Compte approuvé')
                            ->default(false),
                    ])
                    ->columns(2),

                Section::make('Sécurité')
                    ->schema([
                        TextInput::make('password')
                            ->label('Mot de passe')
                            ->password()
//                            ->same('passwordConfirmation')
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create'),

                        //                        TextInput::make('passwordConfirmation')
                        //                            ->label('Confirmer le mot de passe')
                        //                            ->password()
                        //                            ->revealable()
                        //                            ->dehydrated(false)
                        //                            ->required(fn(string $operation): bool => $operation === 'create'),
                    ])
                    ->columns(2),
            ]);
    }
}
