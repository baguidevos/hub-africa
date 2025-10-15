<?php

namespace App\Filament\Admin\Resources\DemandeAccompagnements\Schemas;

use App\Enums\StatutDemandeEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class DemandeAccompagnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Relations')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->native(false)
                            ->relationship('sae', 'nom_sae')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('entrepreneur_id')
                            ->label('Entrepreneur')
                            ->native(false)
                            ->relationship('entrepreneur', 'nom')
                            ->required()
                            ->searchable()
                            ->preload(),

                        Select::make('programme_accompagnement_id')
                            ->label('Programme d\'accompagnement')
                            ->relationship('programmeAccompagnement', 'nom_du_programme',
                                modifyQueryUsing: fn(Builder $query, Get $get) => $query->whereSaeId($get('sae_id')))
                            ->required()
                            ->searchable()
                            ->preload(),
                    ])
                    ->columns(2),

                Section::make('Informations de la demande')
                    ->schema([
                        Select::make('statut_demande')
                            ->label('Statut de la demande')
                            ->options(StatutDemandeEnum::class)
                            ->default(StatutDemandeEnum::En_Attente)
                            ->required(),

                        DatePicker::make('date_demande')
                            ->label('Date de demande')
                            ->required()
                            ->default(now())
                            ->native(false),
                    ])
                    ->columns(2),
            ]);
    }
}
