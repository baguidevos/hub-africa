<?php

namespace App\Filament\Admin\Resources\Personas\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PersonaInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('type_persona_id')
                    ->numeric(),
                TextEntry::make('nom'),
                TextEntry::make('prenom'),
                TextEntry::make('telephone'),
                TextEntry::make('genre'),
                TextEntry::make('profession'),
                TextEntry::make('nationalite'),
                TextEntry::make('adresse'),
                TextEntry::make('pays_residence'),
                IconEntry::make('statut_approbation')
                    ->boolean(),
                IconEntry::make('conditions_utilisation')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
