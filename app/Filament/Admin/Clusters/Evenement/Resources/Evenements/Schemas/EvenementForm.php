<?php

namespace App\Filament\Admin\Clusters\Evenement\Resources\Evenements\Schemas;

use App\Enums\EvenementStatusEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class EvenementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ComponentsGrid::make(2)
                    ->schema([
                        Select::make('sae_id')
                            ->relationship('sae', 'nom_sae')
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
                        ->native(false)
                            ->required(),
                        TextInput::make('lieu')
                            ->required()
                            ->maxLength(255),
                        Select::make('statut')
                            ->options(EvenementStatusEnum::class)
                            ->required(),
                        TextInput::make('max_participants')
                            ->numeric(),
                        FileUpload::make('affiche')
                            ->label('Affiche / Image de l\'événement')
                            ->image()
                            ->disk('public')
                            ->directory('evenements/affiches')
                            ->columnSpanFull(),
                    ])
            ]);
    }
}
