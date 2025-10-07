<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DemandeAccompagnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('entrepreneur.nom')
                    ->numeric(),
                TextEntry::make('programmeAccompagnement.nom_du_programme')
                    ->numeric(),
                TextEntry::make('statut_demande')
                    ->badge(),
                    TextEntry::make('feedback')
                    ->inlineLabel()
                    ->markdown()->columnSpanFull(),
            ]);
    }
}
