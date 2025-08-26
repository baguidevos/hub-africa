<?php

namespace App\Filament\Admin\Resources\LivrableProjets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class LivrableProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('entrepreneur_id')
                    ->relationship('entrepreneur', 'id')
                    ->required(),
                Select::make('projet_id')
                    ->relationship('projet', 'id')
                    ->required(),
                TextInput::make('titre_livrable')
                    ->required(),
                TextInput::make('chemin_livrable')
                    ->required(),
                TextInput::make('text_du_lien'),
                Textarea::make('lien_drive')
                    ->columnSpanFull(),
            ]);
    }
}
