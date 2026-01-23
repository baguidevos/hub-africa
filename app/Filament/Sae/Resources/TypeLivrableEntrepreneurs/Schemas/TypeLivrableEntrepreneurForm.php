<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Schemas;

use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TypeLivrableEntrepreneurForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->columnSpanFull(),
                Checkbox::make('est_obligatoire'),

            ]);
    }
}
