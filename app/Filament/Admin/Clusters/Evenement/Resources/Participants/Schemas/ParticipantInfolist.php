<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Participants\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class ParticipantInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsGrid::make(2)
                    ->schema([
                        TextEntry::make('evenement.titre'),
                        TextEntry::make('nom'),
                        TextEntry::make('prenom'),
                        TextEntry::make('email'),
                    ]),
            ]);
    }
}
