<?php

namespace App\Filament\Admin\Clusters\Blog\Resources\Tags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->columnSpanFull(),
            ]);
    }
}
