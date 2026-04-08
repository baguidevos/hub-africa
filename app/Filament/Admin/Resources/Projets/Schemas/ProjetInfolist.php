<?php

namespace App\Filament\Admin\Resources\Projets\Schemas;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class ProjetInfolist
{
    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            DeleteAction::make(),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Informations Générales')
                        ->description('Vue d\'ensemble du projet')
                        ->schema([
                            TextEntry::make('nom_du_projet')
                                ->label('Nom du projet')
                                ->size(TextSize::Large)
                                ->weight('bold')
                                ->color('primary')
                                ->placeholder('Projet sans nom'),

                            Group::make([
                                TextEntry::make('domaine_projet')
                                    ->label('Domaine')
                                    ->badge()
                                    ->color('info')
                                    ->placeholder('Non spécifié'),
                                TextEntry::make('odd')
                                    ->label('ODD')
                                    ->badge()
                                    ->color('success')
                                    ->placeholder('Non défini'),
                            ])->columns(2),

                            TextEntry::make('etape_actuelle')
                                ->label('Étape actuelle')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'Idéation' => 'gray',
                                    'Validation' => 'warning',
                                    'Développement' => 'info',
                                    'Commercialisation' => 'success',
                                    'Expansion' => 'primary',
                                    default => 'gray',
                                })
                                ->placeholder('Non définie'),

                            TextEntry::make('niveau_accompagnement')
                                ->label('Niveau d\'accompagnement')
                                ->badge()
                                ->color('primary')
                                ->placeholder('Non défini'),
                        ])
                        ->grow(),

                    Section::make('Visuels')
                        ->schema([
                            ImageEntry::make('logo')
                                ->visibility('public')
                                ->disk('public')
                                ->label('Logo')
                                ->circular()
                                ->size(120)
                                ->placeholder('Aucun logo'),

                            ImageEntry::make('affiche')
                                ->visibility('public')
                                ->disk('public')
                                ->label('Affiche')
                                ->square()
                                ->size(120)
                                ->placeholder('Aucune affiche'),
                        ])
                        ->grow(false),
                ])
                    ->from('md'),

                Section::make('Entrepreneur')
                    ->description('Porteur du projet')
                    ->schema([
                        Group::make([
                            TextEntry::make('entrepreneur.nom')
                                ->label('Nom')
                                ->weight('bold'),
                            TextEntry::make('entrepreneur.prenom')
                                ->label('Prénom')
                                ->weight('bold'),
                        ])->columns(2),

                        Group::make([
                            TextEntry::make('entrepreneur.email')
                                ->label('Email')
                                ->icon('heroicon-o-envelope')
                                ->copyable(),
                            TextEntry::make('entrepreneur.telephone')
                                ->label('Téléphone')
                                ->icon('heroicon-o-phone')
                                ->copyable()
                                ->placeholder('Non renseigné'),
                        ])->columns(2),

                        TextEntry::make('entrepreneur.profession')
                            ->label('Profession')
                            ->badge()
                            ->color('info'),
                    ])
                    ->collapsible(),

                Section::make('Description du Projet')
                    ->description('Présentation détaillée')
                    ->schema([
                        TextEntry::make('problematique')
                            ->label('Problématique')
                            ->prose()
                            ->placeholder('Non définie'),

                        TextEntry::make('presentation_produit_service')
                            ->label('Présentation du produit/service')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseignée'),

                        TextEntry::make('proposition_valeur')
                            ->label('Proposition de valeur')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non définie'),

                        TextEntry::make('segments_clients')
                            ->label('Segments de clients')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non définis'),
                    ])
                    ->collapsible(),

                Section::make('Résumé et Pitch')
                    ->description('Présentation synthétique')
                    ->schema([
                        TextEntry::make('resume_projet')
                            ->label('Résumé du projet')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseigné'),

                        TextEntry::make('pitch_projet')
                            ->label('Pitch du projet')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseigné'),
                    ])
                    ->collapsible(),

                Section::make('Financement')
                    ->description('Informations financières')
                    ->schema([
                        Group::make([
                            IconEntry::make('a_leve_des_fonds')
                                ->label('A levé des fonds')
                                ->boolean()
                                ->trueIcon('heroicon-o-check-circle')
                                ->falseIcon('heroicon-o-x-circle')
                                ->trueColor('success')
                                ->falseColor('gray'),

                            TextEntry::make('montant_levee_fonds')
                                ->label('Montant levé')
                                ->money('EUR')
                                ->visible(fn ($record) => $record->a_leve_des_fonds),
                        ])->columns(2),

                        TextEntry::make('montant_investi')
                            ->label('Apport personnel dans le projet')
                            ->money('EUR')
                            ->placeholder('Non renseigné'),
                    ])
                    ->collapsible(),

                Section::make('Progression et Défis')
                    ->description('État d\'avancement et obstacles')
                    ->schema([
                        TextEntry::make('ce_que_vous_avez_realise')
                            ->label('Ce que vous avez réalisé')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non renseigné'),

                        TextEntry::make('prochaines_etapes')
                            ->label('Prochaines étapes')
                            ->prose()
                            ->markdown()
                            ->placeholder('Non définies'),

                        TextEntry::make('blocages')
                            ->label('Blocages rencontrés')
                            ->prose()
                            ->markdown()
                            ->color('warning')
                            ->placeholder('Aucun blocage signalé'),
                    ])
                    ->collapsible(),
            ]);
    }
}
