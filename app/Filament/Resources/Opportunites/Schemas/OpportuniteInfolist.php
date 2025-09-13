<?php

namespace App\Filament\Resources\Opportunites\Schemas;

use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class OpportuniteInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('titre')
                    ->columnSpanFull(),
                TextEntry::make('contenu')
                    ->columnSpanFull()
                    ->markdown()
            ]);
    }
}
