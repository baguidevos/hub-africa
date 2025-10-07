<?php

namespace App\Filament\Admin\Resources\Projets\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('entrepreneur.id')
                    ->numeric(),
                TextEntry::make('domaine_projet'),
                TextEntry::make('odd'),
                TextEntry::make('etape_actuelle'),
                IconEntry::make('a_leve_des_fonds')
                    ->boolean(),
                TextEntry::make('montant_levee_fonds')
                    ->numeric(),
                TextEntry::make('montant_investi')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
