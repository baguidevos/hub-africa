<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccompagnementActifInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de l\'accompagnement')
                    ->schema([
                        TextEntry::make('entrepreneur.nom')
                            ->label('Entrepreneur'),

                        TextEntry::make('programmeAccompagnement.nom_du_programme')
                            ->label('Programme d\'accompagnement'),

                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),

                        TextEntry::make('statut')
                            ->label('Statut')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('Calendrier')
                    ->schema([
                        TextEntry::make('date_debut')
                            ->label('Date de début')
                            ->dateTime(),

                        TextEntry::make('date_fin_prevue')
                            ->label('Date de fin prévue')
                            ->dateTime(),

                        TextEntry::make('date_fin_reelle')
                            ->label('Date de fin réelle')
                            ->dateTime()
                            ->placeholder('En cours'),
                    ])
                    ->columns(2),

                Section::make('Métadonnées')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
