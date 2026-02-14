<?php

namespace App\Filament\Sae\Resources\TypeLivrableEntrepreneurs\Schemas;

use App\Enums\NiveauAccompagnementEnum;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TypeLivrableEntrepreneurForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->columnSpanFull(),
                Checkbox::make('est_obligatoire'),
                TextInput::make('note_max')
                    ->label('Note maximale')
                    ->numeric()
                    ->default(20)
                    ->minValue(1)
                    ->required(),
                TextInput::make('note_min_validation')
                    ->label('Note minimale pour validation')
                    ->numeric()
                    ->default(10)
                    ->minValue(0)
                    ->required(),
                Select::make('niveau_concerne')
                    ->label('Niveau concerné')
                    ->options(NiveauAccompagnementEnum::class)
                    ->required(),
            ]);
    }
}
