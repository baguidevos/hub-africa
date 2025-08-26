<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LivrableProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('entrepreneur.id')
                    ->numeric(),
                TextEntry::make('projet.id')
                    ->numeric(),
                TextEntry::make('titre_livrable'),
                TextEntry::make('chemin_livrable'),
                TextEntry::make('text_du_lien'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
