<?php

namespace App\Helper\Resources\Schemas;

use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Models\Sae;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CoachHelper
{
    public static function configure(Table $table): Table
    {

        return $table->query(
            Sae::find(Auth::user()->sae_id)
                ->coachs()
                ->getQuery()
        )
            ->columns(
                [
                    TextColumn::make('name'),
                    TextColumn::make('prenom'),
                    TextColumn::make('email'),
                ]
            )
            ->emptyStateHeading('Aucun projet accepté à ce jour')
            ->emptyStateDescription('Veuillez accepter un projet et assigne un coach au projet !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn() => DemandeAccompagnementResource::getUrl()),
            ]);
    }

    public static function formConfigure(Schema $schema): Schema
    {
        return $schema->components([
            // Section Informations Personnelles
            Section::make('Informations Personnelles')
                ->schema([
                    TextInput::make('prenom')
                        ->label('Prénom')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('name')
                        ->label('Nom')
                        ->required()
                        ->maxLength(255),

                    Select::make('genre')
                        ->label('Genre')
                        ->options([
                            'Masculin' => 'Masculin',
                            'Féminin' => 'Féminin',
                        ])
                        ->required(),

                    TextInput::make('profession')
                        ->label('Profession')
                        ->maxLength(255)
                        ->placeholder('Ex: Coach en entrepreneuriat'),
                ])
                ->columns(2),

            // Section Coordonnées
            Section::make('Coordonnées')
                ->schema([
                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique('users', 'email')
                        ->maxLength(255),

                    TextInput::make('telephone')
                        ->label('Téléphone')
                        ->tel()
                        ->maxLength(255)
                        ->placeholder('+228 XX XX XX XX'),

                    TextInput::make('adresse')
                        ->label('Adresse')
                        ->maxLength(255),

                    TextInput::make('nationalite')
                        ->label('Nationalité')
                        ->maxLength(255)
                        ->default('Togolaise'),

                    TextInput::make('pays_residence')
                        ->label('Pays de résidence')
                        ->maxLength(255)
                        ->default('Togo'),
                ])
                ->columns(2),

            // Section Mot de passe
            Section::make('Sécurité')
                ->schema([
                    TextInput::make('password')
                        ->label('Mot de passe')
                        ->password()
                        ->required()
                        ->minLength(8)
                        ->same('password_confirmation')
                        ->revealable(),

                    TextInput::make('password_confirmation')
                        ->label('Confirmer le mot de passe')
                        ->password()
                        ->required()
                        ->minLength(8)
                        ->dehydrated(false)
                        ->revealable(),
                ])
                ->columns(2),

            // Section Paramètres du compte
            Section::make('Paramètres du compte')
                ->schema([
                    Toggle::make('is_active')
                        ->label('Compte actif')
                        ->default(true)
                        ->helperText('Le coach pourra se connecter si le compte est actif'),

                    Toggle::make('statut_approbation')
                        ->label('Compte approuvé')
                        ->default(true)
                        ->helperText('Approuver le compte du coach'),
                ])
                ->columns(2),
        ]);
    }
}
