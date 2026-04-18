<?php

namespace App\Filament\Admin\Resources\Saes\Schemas;

use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;

class SaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make('Identification')
                        ->description('Informations de base du SAE')
                        ->schema([
                            TextEntry::make('nom_sae')
                                ->label('Nom du SAE')
                                ->size(TextSize::Large)
                                ->weight('bold')
                                ->color('primary'),

                            TextEntry::make('nom_universite')
                                ->label('Université partenaire')
                                ->icon(Heroicon::OutlinedBuildingLibrary)
                                ->badge()
                                ->default('Aucune'),

                            TextEntry::make('email_sae')
                                ->label('Email de contact')
                                ->iconColor('warning')
                                ->icon(Heroicon::OutlinedEnvelope)
                                ->iconPosition(IconPosition::Before)
                                ->copyable(),
                        ])
                        ->grow(),

                    Section::make('Logo')
                        ->schema([
                            ImageEntry::make('logo')
                                ->label('Logo du SAE')
                                ->state(fn ($record) => $record->logoUrl)
                                ->circular()
                                ->size(150)
                                ->placeholder('Aucun logo'),
                        ])
                        ->grow(false),
                ])
                    ->from('md'),

                Section::make('Vision et Mission')
                    ->description('Orientation stratégique du SAE')
                    ->schema([
                        TextEntry::make('vision')
                            ->label('Vision')
                            ->prose()
                            ->beforeLabel(Action::make('vision')
                                ->hiddenLabel()
                                ->icon(Heroicon::OutlinedEye)
                                ->disabled()
                                ->size('sm')
                            )
                            ->markdown()
                            ->iconPosition(IconPosition::Before)
                            ->color('primary'),

                        TextEntry::make('mission')
                            ->label('Mission')
                            ->prose()
                            ->beforeLabel(Action::make('mission')
                                ->hiddenLabel()
                                ->icon(Heroicon::OutlinedFlag)
                                ->disabled()
                                ->size('sm')
                            )
                            ->markdown()
                            ->color('success'),

                        TextEntry::make('objectifs')
                            ->label('Objectifs')
                            ->prose()
                            ->markdown()
                            ->icon(Heroicon::ArrowDownTray)
                            ->iconPosition(IconPosition::Before)
                            ->color('warning'),
                    ])
                    ->collapsible(),

                Section::make('Services et Description')
                    ->description('Activités et offres du SAE')
                    ->schema([
                        TextEntry::make('services')
                            ->label('Services proposés')
                            ->prose()
                            ->icon(Heroicon::OutlinedCog6Tooth)
                            ->iconPosition(IconPosition::Before)
                            ->markdown(),

                        TextEntry::make('description')
                            ->label('Description détaillée')
                            ->prose()
                            ->markdown()
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->iconPosition(IconPosition::Before),
                    ])
                    ->collapsible(),

                Section::make('Entrepreneurs Associés')
                    ->description('Entrepreneurs liés à ce SAE')
                    ->schema([
                        TextEntry::make('entrepreneurs_count')
                            ->label('Nombre d\'entrepreneurs')
                            ->numeric()
                            ->icon(Heroicon::OutlinedUsers)
                            ->badge()
                            ->color('info')
                            ->state(fn ($record) => $record->entrepreneurs2()->count()),

                        TextEntry::make('entrepreneurs.nom')
                            ->label('Entrepreneurs récents')
                            ->listWithLineBreaks()
                            ->limitList(5)
                            ->expandableLimitedList()
                            ->state(function ($record) {
                                return $record->entrepreneurs()
                                    ->latest()
                                    ->limit(10)
                                    ->get()
                                    ->map(fn ($entrepreneur) => $entrepreneur->nom.' '.$entrepreneur->prenom)
                                    ->toArray();
                            })
                            ->visible(fn ($record) => $record->entrepreneurs()->count() > 0),
                    ])
                    ->collapsible(),

                Section::make('Statistiques')
                    ->description('Indicateurs de performance')
                    ->schema([
                        Group::make([
                            TextEntry::make('projets_actifs')
                                ->label('Projets actifs')
                                ->numeric()
                                ->icon(Heroicon::OutlinedRocketLaunch)
                                ->badge()
                                ->color('success')
                                ->state(function ($record) {
                                    return $record->entrepreneurs()
                                        ->whereHas('projet')
                                        ->count();
                                }),

                            TextEntry::make('entrepreneurs_avec_financement')
                                ->label('Entrepreneurs avec financement')
                                ->numeric()
                                ->icon(Heroicon::OutlinedBanknotes)
                                ->badge()
                                ->color('warning')
                                ->state(function ($record) {
                                    return $record->entrepreneurs()
                                        ->whereHas('projet', function ($query) {
                                            $query->where('a_leve_des_fonds', true);
                                        })
                                        ->count();
                                }),
                        ])->columns(2),

                        TextEntry::make('montant_total_leve')
                            ->label('Montant total levé par les entrepreneurs')
                            ->money('XOF')
                            ->icon(Heroicon::OutlinedCurrencyEuro)
                            ->badge()
                            ->color('primary')
                            ->state(function ($record) {
                                return $record->entrepreneurs()
                                    ->with('projet')
                                    ->get()
                                    ->map(fn ($entrepreneur) => $entrepreneur->projet)
                                    ->sum('montant_levee_fonds');
                            }),
                    ])
                    ->collapsible(),

                Section::make('Informations Système')
                    ->description('Métadonnées')
                    ->schema([
                        Group::make([
                            TextEntry::make('created_at')
                                ->label('Créé le')
                                ->dateTime('d/m/Y H:i')
                                ->icon(Heroicon::CalendarDays),

                            TextEntry::make('updated_at')
                                ->label('Mis à jour le')
                                ->dateTime('d/m/Y H:i')
                                ->icon(Heroicon::OutlinedPencilSquare),
                        ])->columns(2),
                    ])
                    ->collapsible()
                    ->collapsed(),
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
