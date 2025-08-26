<?php

namespace App\Filament\Admin\Resources\Formulaires\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FormulaireForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titre_formulaire')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->required(),
                Textarea::make('fichiers')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('statut_archivage')
                    ->required(),
            ]);
    }
}
