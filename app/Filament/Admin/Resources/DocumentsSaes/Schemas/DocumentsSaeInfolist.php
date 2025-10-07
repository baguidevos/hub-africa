<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class DocumentsSaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('typeDocumentSae.id')
                    ->numeric(),
                TextEntry::make('titre_document'),
                TextEntry::make('chemin_document'),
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
