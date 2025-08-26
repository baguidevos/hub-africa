<?php

namespace App\Filament\Admin\Resources\Opportunites\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class OpportuniteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sae_id')
                    ->relationship('sae', 'id')
                    ->required(),
                Textarea::make('contenu')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
