<?php

namespace App\Filament\Admin\Resources\Saes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nom_sae'),
                TextEntry::make('nom_universite'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('logo'),
                TextEntry::make('deleted_at')
                    ->dateTime(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
