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
                TextEntry::make('entrepreneur.id')
                    ->numeric(),
                TextEntry::make('programmeAccompagnement.id')
                    ->numeric(),
                IconEntry::make('statut_acceptation')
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
