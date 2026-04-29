<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ProgrammeAccompagnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->schema([
                        TextInput::make('nom_du_programme')
                            ->label('Nom du programme')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('description_du_programme')
                            ->label('Description du programme')
                            ->rows(3)
                            ->maxLength(65535),
                    ])
                    ->columns(2),

                Section::make('Relations')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->relationship('sae', 'nom_sae')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('form_id')
                            ->label('Formulaire')
                            ->relationship('form', 'title',
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query->whereSaeId($get('sae_id')))
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Dates')
                    ->schema([
                        DatePicker::make('date_debut')
                            ->label('Date de début')
                            ->required()
                            ->native(false),

                        DatePicker::make('date_fin')
                            ->label('Date de fin')
                            ->required()
                            ->native(false)
//                            ->after('date_debut')
                        ,

                        DatePicker::make('debut_inscription')
                            ->label('Début des inscriptions')
                            ->native(false),

                        DatePicker::make('fin_inscription')
                            ->label('Fin des inscriptions')
                            ->native(false)
//                            ->before('date_debut')
                        ,
                    ])
                    ->columns(2),

                Section::make('État')
                    ->schema([
                        Toggle::make('etat_de_fermeture')
                            ->label('Programme fermé')
                            ->default(false),
                    ]),
            ]);
    }
}
