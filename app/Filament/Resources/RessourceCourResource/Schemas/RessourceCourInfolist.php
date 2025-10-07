<?php

namespace App\Filament\Resources\RessourceCourResource\Schemas;

use App\Models\RessourceCour;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class RessourceCourInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('chemin_de_la_ressource')
                    ->required(),

                TextEntry::make('lien_drive_de_la_ressource')
                    ->required(),

                TextEntry::make('type_de_la_ressource')
                    ->required(),

                TextEntry::make('cours_id')
                    ->required()
                    ->integer(),

                TextEntry::make('created_at')
                    ->label('Created Date')
                    ->state(fn(?RessourceCour $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                TextEntry::make('updated_at')
                    ->label('Last Modified Date')
                    ->state(fn(?RessourceCour $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }
}
