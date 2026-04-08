<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class EvenementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsGrid::make(2)
                    ->schema([
                        TextEntry::make('sae.nom_sae'),
                        TextEntry::make('titre'),
                        TextEntry::make('description')
                            ->html()
                            ->columnSpanFull(),
                        TextEntry::make('date_debut')
                            ->dateTime(),
                        TextEntry::make('date_fin')
                            ->dateTime(),
                        TextEntry::make('lieu'),
                        TextEntry::make('statut'),
                        TextEntry::make('max_participants'),
                    ]),
            ]);
    }
}
