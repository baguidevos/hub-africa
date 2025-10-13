<?php

namespace App\Filament\Admin\Resources\Entrepreneurs\Schemas;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class EntrepreneurInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Informations Personnelles')
                        ->description('Données personnelles de l\'entrepreneur')
                        ->schema([
                            Group::make([
                                TextEntry::make('nom')
                                    ->label('Nom')
                                    ->weight('bold')
                                    ->size(TextSize::Large),
                                TextEntry::make('prenom')
                                    ->label('Prénom')
                                    ->weight('bold')
                                    ->size(TextSize::Large),
                            ])->columns(2),

                            Group::make([
                                TextEntry::make('email')
                                    ->label('Email')
                                    ->icon('heroicon-o-envelope')
                                    ->copyable(),
                                TextEntry::make('telephone')
                                    ->label('Téléphone')
                                    ->icon('heroicon-o-phone')
                                    ->copyable()
                                    ->placeholder('Non renseigné'),
                            ])->columns(2),

                            Group::make([
                                TextEntry::make('genre')
                                    ->label('Genre')
                                    ->badge()
                                    ->color('primary'),
                                TextEntry::make('nationalite')
                                    ->label('Nationalité')
                                    ->icon('heroicon-o-flag'),
                            ])->columns(2),

                            TextEntry::make('adresse')
                                ->label('Adresse')
                                ->icon('heroicon-o-map-pin'),

                            TextEntry::make('pays_residence')
                                ->label('Pays de résidence')
                                ->icon('heroicon-o-globe-alt'),
                        ])
                        ->grow(),

                    Section::make('Statut de Vérification')
                        ->schema([
                            IconEntry::make('email_verified_at')
                                ->label('Email vérifié')
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('danger'),

                            TextEntry::make('email_verified_at')
                                ->label('Vérifié le')
                                ->dateTime('d/m/Y H:i')
                                ->placeholder('Non vérifié')
                                ->visible(fn ($record) => $record->email_verified_at !== null),
                        ])
                        ->grow(false),
                ])
                    ->from('md'),

                Section::make('Profil Professionnel')
                    ->description('Informations sur le parcours professionnel')
                    ->schema([
                        Group::make([
                            TextEntry::make('profession')
                                ->label('Profession')
                                ->badge()
                                ->color('info'),
                            TextEntry::make('statut_professionnel')
                                ->label('Statut professionnel')
                                ->badge()
                                ->color('warning')
                                ->placeholder('Non renseigné'),
                        ])->columns(2),

                        Group::make([
                            TextEntry::make('niveau_etude')
                                ->label('Niveau d\'étude')
                                ->icon('heroicon-o-academic-cap')
                                ->placeholder('Non renseigné'),
                            TextEntry::make('domaine_etude')
                                ->label('Domaine d\'étude')
                                ->icon('heroicon-o-book-open')
                                ->placeholder('Non renseigné'),
                        ])->columns(2),
                    ])
                    ->collapsible(),

                Section::make('Profil Personnel')
                    ->description('Motivations et aspirations personnelles')
                    ->schema([
                        TextEntry::make('passions')
                            ->label('Passions et centres d\'intérêt')
                            ->prose()
                            ->placeholder('Non renseigné'),

                        TextEntry::make('realisations_personnelles')
                            ->label('Réalisations personnelles')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseigné'),

                        TextEntry::make('motivation_projet')
                            ->label('Motivation pour le projet')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseigné'),

                        TextEntry::make('plus_grande_faiblesse')
                            ->label('Plus grande faiblesse')
                            ->prose()
                            ->color('warning')
                            ->placeholder('Non renseigné'),
                    ])
                    ->collapsible(),

                Section::make('Informations de Provenance')
                    ->description('Lien avec le SAE')
                    ->schema([
                        TextEntry::make('sae.nom_sae')
                            ->label('SAE de provenance')
                            ->badge()
                            ->color('success')
                            ->placeholder('Aucune provenance'),

                        TextEntry::make('sae.nom_universite')
                            ->label('Université')
                            ->icon('heroicon-o-building-library')
                            ->placeholder('Non renseigné'),
                    ])
                    ->visible(fn ($record) => $record->sae_id !== null)
                    ->collapsible(),

            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make(),
        ];
    }
}

// TextEntry::make('user.name')
//     ->numeric(),
// TextEntry::make('nom'),
// TextEntry::make('prenom'),
// TextEntry::make('genre'),
// TextEntry::make('telephone'),
// TextEntry::make('profession'),
// TextEntry::make('nationalite'),
// TextEntry::make('adresse'),
// TextEntry::make('pays_residence'),
// TextEntry::make('statut_professionnel'),
// TextEntry::make('niveau_etude'),
// TextEntry::make('domaine_etude'),
// TextEntry::make('created_at')
//     ->dateTime(),
// TextEntry::make('updated_at')
//     ->dateTime(),
// TextEntry::make('deleted_at')
//     ->dateTime(),
