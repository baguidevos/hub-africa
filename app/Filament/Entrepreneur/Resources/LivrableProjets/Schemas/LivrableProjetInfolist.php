<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas;

use App\Filament\Infolists\Components\PdfDisplayEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LivrableProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                PdfDisplayEntry::make('chemin_livrable')
                    ->hiddenLabel()
                    ->columnSpanFull(),
                //                TextEntry::make('lien_drive')
            ]);
    }
}
