<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Informations Personnelles')
                        ->description('Données personnelles de l\'utilisateur')
                        ->schema([
                            Group::make([
                                TextEntry::make('name')
                                    ->label('Nom')
                                    ->weight('bold')
                                    ->size(TextSize::Large),
                                TextEntry::make('prenom')
                                    ->label('Prénom')
                                    ->weight('bold')
                                    ->size(TextSize::Large)
                                    ->placeholder('Non renseigné'),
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
                                    ->color('primary')
                                    ->placeholder('Non renseigné'),
                                TextEntry::make('nationalite')
                                    ->label('Nationalité')
                                    ->icon('heroicon-o-flag')
                                    ->placeholder('Non renseignée'),
                            ])->columns(2),

                            TextEntry::make('adresse')
                                ->label('Adresse')
                                ->icon('heroicon-o-map-pin')
                                ->placeholder('Non renseignée'),

                            TextEntry::make('pays_residence')
                                ->label('Pays de résidence')
                                ->icon('heroicon-o-globe-alt')
                                ->placeholder('Non renseigné'),
                        ])
                        ->grow(),

                    Section::make('Statuts')
                        ->schema([
                            IconEntry::make('is_active')
                                ->label('Compte actif')
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('danger'),

                            IconEntry::make('statut_approbation')
                                ->label('Compte approuvé')
                                ->boolean()
                                ->trueIcon('heroicon-o-check-badge')
                                ->falseIcon('heroicon-o-clock')
                                ->trueColor('success')
                                ->falseColor('warning'),

                            IconEntry::make('email_verified_at')
                                ->label('Email vérifié')
                                ->boolean()
                                ->getStateUsing(fn ($record) => $record->email_verified_at !== null)
                                ->trueIcon('heroicon-o-shield-check')
                                ->falseIcon('heroicon-o-shield-exclamation')
                                ->trueColor('success')
                                ->falseColor('danger'),

                            IconEntry::make('conditions_utilisation')
                                ->label('CGU acceptées')
                                ->boolean()
                                ->trueIcon('heroicon-o-document-check')
                                ->falseIcon('heroicon-o-document-minus')
                                ->trueColor('success')
                                ->falseColor('danger'),

                            TextEntry::make('email_verified_at')
                                ->label('Email vérifié le')
                                ->dateTime('d/m/Y H:i')
                                ->placeholder('Non vérifié')
                                ->visible(fn ($record) => $record->email_verified_at !== null),
                        ])
                        ->grow(false),
                ])
                    ->from('md'),

                Section::make('Rôle et Affiliation')
                    ->description('Type d\'utilisateur et SAE de rattachement')
                    ->schema([
                        Group::make([
                            TextEntry::make('typeUser.name')
                                ->label('Type d\'utilisateur')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'Admin' => 'danger',
                                    'SAE Manager' => 'primary',
                                    'Entrepreneur' => 'success',
                                    'Mentor' => 'warning',
                                    'Investisseur' => 'info',
                                    default => 'gray',
                                })
                                ->icon('heroicon-o-user-circle'),

                            TextEntry::make('typeUser.description')
                                ->label('Description du rôle')
                                ->prose()
                                ->placeholder('Aucune description'),
                        ])->columns(2),

                        Group::make([
                            TextEntry::make('sae.nom_sae')
                                ->label('SAE de rattachement')
                                ->badge()
                                ->color('info')
                                ->icon('heroicon-o-building-office')
                                ->placeholder('Aucun SAE'),

                            TextEntry::make('sae.nom_universite')
                                ->label('Université partenaire')
                                ->icon('heroicon-o-building-library')
                                ->placeholder('Aucune université'),
                        ])->columns(2),

                        TextEntry::make('sae.email_sae')
                            ->label('Email du SAE')
                            ->icon('heroicon-o-envelope')
                            ->copyable()
                            ->placeholder('Aucun email')
                            ->visible(fn ($record) => $record->sae_id !== null),
                    ])
                    ->collapsible(),

                Section::make('Profil Professionnel')
                    ->description('Informations sur le parcours professionnel')
                    ->schema([
                        TextEntry::make('profession')
                            ->label('Profession')
                            ->badge()
                            ->color('secondary')
                            ->icon('heroicon-o-briefcase')
                            ->placeholder('Non renseignée'),
                    ])
                    ->visible(fn ($record) => $record->profession !== null)
                    ->collapsible(),

                Section::make('Statistiques d\'Activité')
                    ->description('Données d\'utilisation et métriques')
                    ->schema([
                        Group::make([
                            TextEntry::make('created_at')
                                ->label('Inscrit le')
                                ->dateTime('d/m/Y H:i')
                                ->icon('heroicon-o-calendar'),

                            TextEntry::make('updated_at')
                                ->label('Dernière modification')
                                ->dateTime('d/m/Y H:i')
                                ->icon('heroicon-o-pencil'),
                        ])->columns(2),

                        TextEntry::make('jours_depuis_inscription')
                            ->label('Membre depuis')
                            ->state(function ($record) {
                                $days = $record->created_at->diffInDays(now());
                                if ($days === 0) {
                                    return 'Aujourd\'hui';
                                }
                                if ($days === 1) {
                                    return '1 jour';
                                }
                                if ($days < 30) {
                                    return $days.' jours';
                                }
                                if ($days < 365) {
                                    return round($days / 30).' mois';
                                }

                                return round($days / 365, 1).' années';
                            })
                            ->badge()
                            ->color('info')
                            ->icon('heroicon-o-clock'),
                    ])
                    ->collapsible(),

                // Section conditionnelle pour les entrepreneurs
                Section::make('Projets Entrepreneuriaux')
                    ->description('Projets portés par cet entrepreneur')
                    ->schema([
                        TextEntry::make('projets_count')
                            ->label('Nombre de projets')
                            ->numeric()
                            ->icon('heroicon-o-rocket-launch')
                            ->badge()
                            ->color('success')
                            ->state(function ($record) {
                                if ($record->relationLoaded('projets')) {
                                    return $record->projets->count();
                                }

                                return $record->projets()->count() ?? 0;
                            }),

                        TextEntry::make('projets_actifs')
                            ->label('Projets en cours')
                            ->numeric()
                            ->icon('heroicon-o-play')
                            ->badge()
                            ->color('warning')
                            ->state(function ($record) {
                                return $record->projets()
                                    ->whereIn('etape_actuelle', ['Développement', 'Commercialisation'])
                                    ->count() ?? 0;
                            }),

                        TextEntry::make('projets_finances')
                            ->label('Projets financés')
                            ->numeric()
                            ->icon('heroicon-o-banknotes')
                            ->badge()
                            ->color('primary')
                            ->state(function ($record) {
                                return $record->projets()
                                    ->where('a_leve_des_fonds', true)
                                    ->count() ?? 0;
                            }),
                    ])
                    ->visible(fn ($record) => $record->typeUser?->name === 'Entrepreneur')
                    ->collapsible(),

                Section::make('Informations Système')
                    ->description('Métadonnées techniques')
                    ->schema([
                        Group::make([
                            TextEntry::make('id')
                                ->label('ID utilisateur')
                                ->badge()
                                ->color('gray'),

                            TextEntry::make('remember_token')
                                ->label('Token de session')
                                ->placeholder('Aucun token actif')
                                ->visible(fn ($record) => $record->remember_token !== null)
                                ->formatStateUsing(fn ($state) => 'Token actif')
                                ->badge()
                                ->color('info'),
                        ])->columns(2),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}
