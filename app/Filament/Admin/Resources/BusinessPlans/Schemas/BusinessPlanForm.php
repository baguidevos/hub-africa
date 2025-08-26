<?php

namespace App\Filament\Admin\Resources\BusinessPlans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class BusinessPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('project_id')
                    ->required()
                    ->numeric(),
                TextInput::make('num_enregistrement'),
                DatePicker::make('date_debut_activite'),
                TextInput::make('annee_demarrage')
                    ->numeric(),
                TextInput::make('ca_mensuel')
                    ->numeric(),
                TextInput::make('ca_annuel')
                    ->numeric(),
                TextInput::make('ca_annee_passee')
                    ->numeric(),
                TextInput::make('ca_annuel_passe')
                    ->numeric(),
                TextInput::make('depenses_mensuelles')
                    ->numeric(),
                TextInput::make('benefices_net_moyen')
                    ->numeric(),
                Textarea::make('produits_services')
                    ->columnSpanFull(),
                Textarea::make('activites_cles')
                    ->columnSpanFull(),
                Textarea::make('besoin_ressources')
                    ->columnSpanFull(),
                Textarea::make('partenaires_cles')
                    ->columnSpanFull(),
                Textarea::make('structure_couts')
                    ->columnSpanFull(),
                Textarea::make('sources_revenus')
                    ->columnSpanFull(),
                Textarea::make('strategie_marketing')
                    ->columnSpanFull(),
            ]);
    }
}
