<?php

namespace App\Helper\Resources\Schemas;

use App\Filament\Resources\DemandeAccompagnements\DemandeAccompagnementResource;
use App\Models\Sae;
use Filament\Actions\Action;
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
            )
            ->emptyStateHeading('Aucun projet accepté à ce jour')
            ->emptyStateDescription('Veuillez accepter un projet et assigne un coach au projet !')
            ->emptyStateActions([
                Action::make('acceptation')
                    ->label('Voir les demandes')
                    ->url(fn () => DemandeAccompagnementResource::getUrl()),
            ]);
    }

    public static function formConfigure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name'),
        ]);
    }
}
