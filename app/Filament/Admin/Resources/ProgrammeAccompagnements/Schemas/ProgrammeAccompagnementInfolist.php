<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgrammeAccompagnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        TextEntry::make('nom_du_programme')
                            ->label('Nom du programme'),

                        TextEntry::make('description_du_programme')
                            ->label('Description du programme')
                            ->markdown(),
                    ])
                    ->columns(2),

                Section::make('Relations')
                    ->schema([
                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),

                        TextEntry::make('form.title')
                            ->label('Formulaire'),
                    ])
                    ->columns(2),

                Section::make('Dates')
                    ->schema([
                        TextEntry::make('date_debut')
                            ->label('Date de début')
                            ->date(),

                        TextEntry::make('date_fin')
                            ->label('Date de fin')
                            ->date(),

                        TextEntry::make('debut_inscription')
                            ->label('Début des inscriptions')
                            ->date()
                            ->placeholder('Non défini'),

                        TextEntry::make('fin_inscription')
                            ->label('Fin des inscriptions')
                            ->date()
                            ->placeholder('Non défini'),
                    ])
                    ->columns(2),

                Section::make('État et métadonnées')
                    ->schema([
                        IconEntry::make('etat_de_fermeture')
                            ->label('Programme fermé')
                            ->boolean(),

                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),
                    ])
                    ->columns(3),
            ]);
    }
}
