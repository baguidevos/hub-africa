<?php

namespace App\Filament\Admin\Resources\BusinessPlans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BusinessPlanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('project_id')
                    ->numeric(),
                TextEntry::make('num_enregistrement'),
                TextEntry::make('date_debut_activite')
                    ->date(),
                TextEntry::make('annee_demarrage')
                    ->numeric(),
                TextEntry::make('ca_mensuel')
                    ->numeric(),
                TextEntry::make('ca_annuel')
                    ->numeric(),
                TextEntry::make('ca_annee_passee')
                    ->numeric(),
                TextEntry::make('ca_annuel_passe')
                    ->numeric(),
                TextEntry::make('depenses_mensuelles')
                    ->numeric(),
                TextEntry::make('benefices_net_moyen')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
