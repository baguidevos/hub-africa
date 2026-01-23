<?php

namespace App\Filament\Sae\Resources\DemandeAccompagnements\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DemandeAccompagnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('entrepreneur_id')
                    ->relationship('entrepreneur', 'id')
                    ->required(),
                Select::make('programme_accompagnement_id')
                    ->relationship('programmeAccompagnement', 'id')
                    ->required(),
                Toggle::make('statut_acceptation')
                    ->required(),
                Textarea::make('commentaire')
                    ->columnSpanFull(),
            ]);
    }
}
