<?php

namespace App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TypeLivrableEntrepreneurInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du type de livrable')
                    ->schema([
                        TextEntry::make('sae.nom_sae')
                            ->label('SAE'),

                        TextEntry::make('libelle')
                            ->label('Libellé'),

                        IconEntry::make('est_obligatoire')
                            ->label('Est obligatoire')
                            ->boolean(),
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
