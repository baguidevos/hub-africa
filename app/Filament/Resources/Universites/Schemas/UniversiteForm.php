<?php

namespace App\Filament\Resources\Universites\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UniversiteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom')
                    ->required(),
                TextInput::make('logo'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
            ]);
    }
}
