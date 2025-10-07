<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProgrammeAccompagnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('sae.id')
                    ->numeric(),
                TextEntry::make('formulaire_id')
                    ->numeric(),
                TextEntry::make('date_debut')
                    ->date(),
                TextEntry::make('date_fin')
                    ->date(),
                TextEntry::make('debut_inscription')
                    ->date(),
                TextEntry::make('fin_inscription')
                    ->date(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
