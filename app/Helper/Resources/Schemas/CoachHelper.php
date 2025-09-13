<?php

namespace App\Helper\Resources\Schemas;

use App\Enums\TypeRessourceEnum;
use App\Enums\TypeUserEnum;
use App\Models\Sae;
use App\Models\TypeUser;
use App\Models\User;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class CoachHelper
{

    public static function configure(Table $table): Table
    {

        return $table->query(
            Sae::find(Auth::user()->sae_id)
                ->coachs()
                ->getQuery()
        )
            ->columns(
                [
                    TextColumn::make('name'),
                    TextColumn::make('prenom'),
                    TextColumn::make('email'),
                ]
            );
    }


    public static function formConfigure(Schema $schema) : Schema
    {
        return $schema->components([
            TextInput::make('name')
        ]);
    }
}
