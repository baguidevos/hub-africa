<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Activites\Schemas;

use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class ActiviteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsGrid::make(2)
                ->columnSpanFull()
                    ->schema([
                        TextEntry::make('evenement.titre'),
                        TextEntry::make('titre'),
                        TextEntry::make('description')
                            ->html()
                            ->columnSpanFull(),
                        TextEntry::make('date_debut')
                            ->dateTime(),
                        TextEntry::make('date_fin')
                            ->dateTime(),
                        TextEntry::make('lieu'),
                    ])
            ]);
    }
}
