<?php

namespace App\Filament\Admin\Resources\TypeDocumentSaes\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TypeDocumentSaeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du type de document')
                    ->schema([
                        TextEntry::make('libelle')
                            ->label('Libellé'),

                        TextEntry::make('documents_count')
                            ->label('Nombre de documents associés')
                            ->state(fn ($record) => $record->documents()->count()),
                    ])
                    ->columns(2),

                Section::make('Métadonnées')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Créé le')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->label('Modifié le')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
