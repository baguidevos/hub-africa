<?php

namespace App\Filament\Resources\Opportunites\Schemas;

use App\Helper\CompoenentHelper;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OpportuniteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titre')
                    ->required(),
                CompoenentHelper::getRichEditorComponent('contenu')
                    ->label('Rédiger le contenu de votre publication')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
