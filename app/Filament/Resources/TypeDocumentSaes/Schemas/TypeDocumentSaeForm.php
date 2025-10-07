<?php

namespace App\Filament\Resources\TypeDocumentSaes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TypeDocumentSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->required(),
            ]);
    }
}
