<?php

namespace App\Filament\Sae\Clusters\Evenement\Resources\Activites\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class ActiviteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsGrid::make(2)
                    ->schema([
                        Select::make('evenement_id')
                            ->relationship('evenement', 'titre')
                            ->required(),
                        TextInput::make('titre')
                            ->required()
                            ->maxLength(255),
                        RichEditor::make('description')
                            ->columnSpanFull(),
                        DateTimePicker::make('date_debut')
                            ->native(false)
                            ->required(),
                        DateTimePicker::make('date_fin')
                            ->native(false),
                        TextInput::make('lieu')
                            ->maxLength(255),
                    ]),
            ]);
    }
}
