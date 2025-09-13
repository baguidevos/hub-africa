<?php

namespace App\Filament\Resources\CoursResource\Schemas;

use App\Models\Cour;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CourInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nom_du_cours')
                    ->required(),

                TextEntry::make('resume_du_cours')
                    ->required(),

                IconEntry::make('est_public')
                    ->boolean(),

                TextEntry::make('etape_accompagnement')
                    ->required(),

                TextEntry::make('created_at')
                    ->label('Created Date')
                    ->state(fn(?Cour $record): string => $record?->created_at?->diffForHumans() ?? '-'),

                TextEntry::make('updated_at')
                    ->label('Last Modified Date')
                    ->state(fn(?Cour $record): string => $record?->updated_at?->diffForHumans() ?? '-'),
            ]);
    }
}
