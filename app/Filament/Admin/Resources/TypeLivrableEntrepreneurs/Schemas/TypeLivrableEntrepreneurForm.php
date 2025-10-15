<?php

namespace App\Filament\Admin\Resources\TypeLivrableEntrepreneurs\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TypeLivrableEntrepreneurForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du type de livrable')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->relationship('sae', 'nom_sae')
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('libelle')
                            ->label('Libellé')
                            ->required()
                            ->maxLength(255),

                        Toggle::make('est_obligatoire')
                            ->label('Est obligatoire')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }
}
