<?php

namespace App\Helper\Resources\Schemas;

use App\Filament\Sae\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Models\Sae;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CoachHelper
{
    public static function configure(Table $table): Table
    {
        return $table->query(
            \App\Services\AuthServices::AuthUserSae()->allCoachsQuery()
        )
            ->columns(
                [
                    TextColumn::make('name')
                        ->label('Nom')
                        ->sortable()
                        ->searchable(),
                    TextColumn::make('prenom')
                        ->label('Prénom')
                        ->sortable()
                        ->searchable(),
                    TextColumn::make('email')
                        ->label('Email')
                        ->sortable()
                        ->searchable(),
                    IconColumn::make('statut_approbation')
                        ->label('Approuvé')
                        ->boolean()
                        ->trueIcon('heroicon-o-check-badge')
                        ->falseIcon('heroicon-o-clock')
                        ->trueColor('success')
                        ->falseColor('warning'),
                    TextColumn::make('sae_status')
                        ->label('Affiliation')
                        ->badge()
                        ->getStateUsing(fn($record) => $record->sae_id ? 'Affilié' : 'En attente d\'adhésion')
                        ->color(fn($record) => $record->sae_id ? 'success' : 'warning'),
                ]
            )
            ->actions([
                \Filament\Actions\ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    Action::make('toggle_approval')
                        ->label(fn ($record) => $record->statut_approbation ? 'Désapprouver' : 'Approuver')
                        ->icon(fn ($record) => $record->statut_approbation ? 'heroicon-o-x-mark' : 'heroicon-o-check-badge')
                        ->color(fn ($record) => $record->statut_approbation ? 'warning' : 'success')
                        ->requiresConfirmation()
                        ->modalHeading(fn ($record) => $record->statut_approbation ? 'Désapprouver le coach' : 'Approuver le coach')
                        ->modalDescription(fn ($record) => $record->statut_approbation
                            ? 'Êtes-vous sûr de vouloir désapprouver ce coach ?'
                            : 'Êtes-vous sûr de vouloir approuver ce coach ? Il sera officiellement rattaché à votre SAE.'
                        )
                        ->modalSubmitActionLabel(fn ($record) => $record->statut_approbation ? 'Désapprouver' : 'Approuver')
                        ->action(function ($record) {
                            $isApproving = ! $record->statut_approbation;
                            
                            $data = ['statut_approbation' => $isApproving];
                            
                            if ($isApproving && $record->requested_sae_id) {
                                $data['sae_id'] = $record->requested_sae_id;
                                $data['requested_sae_id'] = null;
                            }
                            
                            $record->update($data);

                            Notification::make()
                                ->title($record->statut_approbation ? 'Coach approuvé' : 'Coach désapprouvé')
                                ->body("Le compte de {$record->name} {$record->prenom} a été ".
                                       ($record->statut_approbation ? 'approuvé' : 'désapprouvé').' avec succès.')
                                ->color($record->statut_approbation ? 'success' : 'warning')
                                ->send();
                        }),
                ])
            ])
            ->emptyStateHeading('Aucun coach trouvé')
            ->emptyStateDescription('Vous n\'avez pas encore de coach affilié ou en attente d\'adhésion.')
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
