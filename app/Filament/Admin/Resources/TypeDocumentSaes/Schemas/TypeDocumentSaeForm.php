<?php

namespace App\Filament\Admin\Resources\TypeDocumentSaes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TypeDocumentSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->label('Libellé')
                    ->required()
                    ->maxLength(255),
                Select::make('sae_id')
                    ->label('SAE')
                    ->required()
                    ->relationship('sae', 'nom_sae')
//                ->searchable()
                    ->native(false),
                //                ->preload()
            ]);
    }
}
