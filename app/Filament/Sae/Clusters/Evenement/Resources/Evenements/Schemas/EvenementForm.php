<?php

namespace App\Filament\Sae\Clusters\Evenement\Resources\Evenements\Schemas;

use App\Enums\EvenementStatusEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EvenementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Les inforations sur l\'événement')
                    ->description('Entrer les informations sur l\'événement')
                    ->iconColor('info')
                    ->icon(Heroicon::Wrench)
                    ->schema(
                        [
                            Grid::make(2)
                                ->schema(
                                    [
                                        // Select::make('sae_id')
                                        //     ->default(auth()->user()->sae_id)
                                        //     ->relationship('sae', 'nom_sae')
                                        //     ->hidden()
                                        //     ->dehydrated()
                                        //     ->required(),
                                        TextInput::make('titre')
                                            ->required()
                                            ->maxLength(255),
                                        RichEditor::make('description')
                                            ->columnSpanFull(),
                                        Grid::make(2)
                                            ->schema([
                                                DateTimePicker::make('date_debut')
                                                    ->native(false)
                                                    ->required(),
                                                DateTimePicker::make('date_fin')
                                                    ->native(false)
                                                    ->required(),
                                            ]),
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('lieu')
                                                    ->required()
                                                    ->maxLength(255),
                                                Select::make('statut')
                                                    ->options(EvenementStatusEnum::class)
                                                    ->required(),
                                                TextInput::make('max_participants')
                                                    ->numeric(),
                                            ]),
                                        FileUpload::make('affiche')
                                            ->label('Affiche / Image de l\'événement')
                                            ->image()
                                            ->disk('public')
                                            ->directory('evenements/affiches')
                                            ->columnSpanFull(),
                                    ]
                                ),



                        ]
                    )->columns(1),

                Section::make('Activités de l\'événement')
                    ->icon(Heroicon::Tv)
                    ->iconColor('info')

                    ->description('Ajoutez les activités prévues pour cet événement')
                    ->schema([
                        Repeater::make('activites')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('titre')
                                            ->required()
                                            ->maxLength(255)
                                            ->columnSpan(3),
                                        Textarea::make('description')
                                            ->rows(2)
                                            ->columnSpan(3),
                                        DateTimePicker::make('date_debut')
                                            ->label('Date et heure de début')
                                            ->native(false)
                                            ->required(),
                                        DateTimePicker::make('date_fin')
                                            ->label('Date et heure de fin')
                                            ->native(false)
                                            ->required(),
                                        TextInput::make('lieu')
                                            ->maxLength(255),
                                    ]),
                            ])
                            ->reorderable()
                            ->collapsible()
                            ->deletable()
                            ->itemLabel(fn(array $state): ?string => $state['titre'] ?? null)
                            ->addActionLabel('Ajouter une activité')
                            ->columns(1),
                    ])
                    ->collapsible()
                    ->collapsed(false),
            ]);
    }
}
