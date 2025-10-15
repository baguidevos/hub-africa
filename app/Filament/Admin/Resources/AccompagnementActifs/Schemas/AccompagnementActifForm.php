<?php

namespace App\Filament\Admin\Resources\AccompagnementActifs\Schemas;

use App\Enums\StatutAccompagnementActifEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AccompagnementActifForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Relations')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->relationship('sae', 'nom_sae')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('entrepreneur_id')
                            ->label('Entrepreneur')
                            ->relationship('entrepreneur', 'nom')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('programme_accompagnement_id')
                            ->label('Programme d\'accompagnement')
                            ->relationship('programmeAccompagnement', 'nom_du_programme')
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Dates et statut')
                    ->schema([
                        DateTimePicker::make('date_debut')
                            ->label('Date de début')
                            ->required()
                            ->native(false),

                        DateTimePicker::make('date_fin_prevue')
                            ->label('Date de fin prévue')
                            ->native(false)
                            ->after('date_debut'),

                        DateTimePicker::make('date_fin_reelle')
                            ->label('Date de fin réelle')
                            ->native(false),

                        Select::make('statut')
                            ->label('Statut')
                            ->options(StatutAccompagnementActifEnum::class)
                            ->default(StatutAccompagnementActifEnum::En_Cours)
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
