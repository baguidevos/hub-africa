<?php

namespace App\Filament\Admin\Resources\ProgrammeAccompagnements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProgrammeAccompagnementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sae_id')
                    ->relationship('sae', 'id')
                    ->required(),
                TextInput::make('formulaire_id')
                    ->numeric(),
                DatePicker::make('date_debut')
                    ->required(),
                DatePicker::make('date_fin')
                    ->required(),
                DatePicker::make('debut_inscription'),
                DatePicker::make('fin_inscription'),
            ]);
    }
}
