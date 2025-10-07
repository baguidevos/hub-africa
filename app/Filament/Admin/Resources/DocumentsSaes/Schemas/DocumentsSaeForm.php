<?php

namespace App\Filament\Admin\Resources\DocumentsSaes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DocumentsSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type_document_sae_id')
                    ->relationship('typeDocumentSae', 'id')
                    ->required(),
                TextInput::make('titre_document')
                    ->required(),
                TextInput::make('chemin_document')
                    ->required(),
                TextInput::make('text_du_lien'),
                Textarea::make('lien_drive')
                    ->columnSpanFull(),
            ]);
    }
}
