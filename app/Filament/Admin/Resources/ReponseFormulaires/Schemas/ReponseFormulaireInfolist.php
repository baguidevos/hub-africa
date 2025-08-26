<?php

namespace App\Filament\Admin\Resources\ReponseFormulaires\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReponseFormulaireInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('formulaire.blade.php.id')
                    ->numeric(),
                TextEntry::make('entrepreneur.id')
                    ->numeric(),
                IconEntry::make('statut_validation')
                    ->boolean(),
                IconEntry::make('statut_archivage')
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
