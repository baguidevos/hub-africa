<?php

namespace App\Filament\Admin\Resources\ReponseFormulaires\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReponseFormulaireForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('formulaire_id')
                    ->relationship('formulaire.blade.php', 'id')
                    ->required(),
                Select::make('entrepreneur_id')
                    ->relationship('entrepreneur', 'id')
                    ->required(),
                Textarea::make('reponses')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('statut_validation')
                    ->required(),
                Toggle::make('statut_archivage')
                    ->required(),
            ]);
    }
}
