<?php

namespace App\Filament\Partenaire\Resources\Projets\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
// use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;

class ProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Project Header Section
                Section::make()
                    ->schema([
                        Flex::make([
                            // Left side - Project info
                            Group::make([
                                TextEntry::make('entrepreneur.nom')
                                    ->label('Porté par')
                                    ->icon(Heroicon::OutlinedUserCircle)
                                    ->iconColor('primary')
                                    ->weight(FontWeight::SemiBold),

                                TextEntry::make('nom_du_projet')
                                    ->size('2xl')
                                    ->weight(FontWeight::Bold)
                                    ->html()
                                    ->columnSpanFull(),
                            ]),

                            Group::make([
                                TextEntry::make('domaine_projet')
                                    ->badge()
                                    ->color('primary')
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('etape_actuelle')
                                    ->badge()
                                    ->color('gray')
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('niveau_accompagnement')
                                    ->badge()
                                    ->color('gray')
                                    ->weight(FontWeight::Bold),
                            ]),

                            


                        ])->from('lg'),
                    ])
                    ->columnSpanFull(),

                // Hero Image
                Section::make()
                    ->schema([

                        ImageEntry::make('affiche')
                            ->hiddenLabel()
                            ->state(fn() => $record?->afficheUrl ?? asset('placeholder.jpg'))
                            ->imageHeight(400)
                            ->imageWidth('full')
                            ->extraImgAttributes(['class' => 'rounded-2xl w-full'])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                // Main content grid
                Grid::make(3)
                    ->schema([
                        // Left column - Main content
                        Group::make([
                            // Description
                            Section::make('À propos du projet')
                                ->icon(Heroicon::OutlinedLightBulb)
                                ->iconColor('primary')
                                ->schema([
                                    TextEntry::make('resume_projet')
                                        ->hiddenLabel()
                                        ->html()
                                        ->prose()
                                        ->columnSpanFull(),
                                ]),

                            // Problematique & Solution Grid
                            Grid::make(2)
                                ->schema([
                                    Section::make('Problématique')
                                        ->icon(Heroicon::Tag)
                                        ->iconColor('danger')
                                        ->schema([
                                            TextEntry::make('problematique')
                                                ->hiddenLabel()
                                                ->html()
                                                ->columnSpanFull(),
                                        ]),

                                    Section::make('Proposition de valeur')
                                        ->icon(Heroicon::CheckCircle)
                                        ->iconColor('success')
                                        ->schema([
                                            TextEntry::make('proposition_valeur')
                                                ->hiddenLabel()
                                                ->html()
                                                ->columnSpanFull(),
                                        ]),
                                ]),


                            // Segments & Pitch
                            Grid::make(1)
                                ->schema([
                                    Section::make('Segments Clients')
                                        ->icon(Heroicon::OutlinedUser)
                                        ->iconColor('primary')
                                        ->schema([
                                            TextEntry::make('segments_clients')
                                                ->hiddenLabel()
                                                ->html()
                                                ->columnSpanFull(),
                                        ]),
                                ]),
                            Grid::make(1)
                                ->schema([
                                    Section::make('Le Pitch')
                                        ->icon(Heroicon::OutlinedRocketLaunch)
                                        ->iconColor('primary')
                                        ->schema([
                                            TextEntry::make('pitch_projet')
                                                ->hiddenLabel()
                                                ->html()
                                                ->extraAttributes(['class' => 'italic p-6 rounded-xl border'])
                                                ->columnSpanFull(),
                                        ]),
                                ]),

                        ])->columnSpan(2),

                        // Right column - Sidebar
                        Group::make([
                            Section::make('Informations entrepreneur')
                                ->schema([
                                    Group::make([
                                        TextEntry::make('entrepreneur.nom')
                                            ->hiddenLabel()
                                            ->weight(FontWeight::Bold)
                                            ->size('lg'),

                                        TextEntry::make('entrepreneur.profession')
                                            ->hiddenLabel()
                                            ->color('primary')
                                            ->weight(FontWeight::Medium),
                                    ])
                                        ->extraAttributes(['class' => 'flex items-center gap-4 mb-6']),

                                    TextEntry::make('entrepreneur.email')
                                        ->icon(Heroicon::Envelope)
                                        ->iconColor('gray')
                                        ->copyable()
                                        ->visible(fn($record) => !empty($record->entrepreneur->email)),

                                    TextEntry::make('created_at')
                                        ->label('Membre depuis')
                                        ->icon(Heroicon::Calendar)
                                        ->iconColor('gray')
                                        ->date('Y')
                                        ->prefix('Membre depuis '),

                                    TextEntry::make('entrepreneur.sae.nom_sae')
                                        ->label('Structure d\'accompagnement')
                                        ->weight(FontWeight::Bold)
                                        ->color('primary')
                                        ->visible(fn($record) => !empty($record->entrepreneur->sae))
                                        ->url(
                                            fn($record) => $record->entrepreneur->sae
                                            ? route('filament.admin.resources.saes.view', $record->entrepreneur->sae)
                                            : null
                                        ),

                                    TextEntry::make('entrepreneur.sae.universite')
                                        ->hiddenLabel()
                                        ->icon(Heroicon::Briefcase)
                                        ->iconColor('gray')
                                        ->visible(fn($record) => !empty($record->entrepreneur->sae)),
                                ])
                                ->extraAttributes(['class' => 'lg:sticky lg:top-24']),
                        ])->columnSpan(1),
                    ])->columnSpanFull(),
            ]);
    }
}
