<?php

namespace App\Filament\Entrepreneur\Resources\DemandeAccompagnements\Schemas;

use App\Models\DemandeAccompagnement;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class DemandeAccompagnementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('entrepreneur.nom')
                ->label('Nom de l\'entrepreneur'),
                TextEntry::make('programmeAccompagnement.nom_du_programme')
                    ->label('Nom du programme d\'accompagnement'),
                TextEntry::make('statut_demande')
                    ->badge(),

                    TextEntry::make('commentaire')
                    ->label('La demande')
                    ->formatStateUsing(fn (string $state): HtmlString => new HtmlString($state))
                    ->extraAttributes(['class' => 'bg-white dark:bg-gray-800 rounded-lg shadow p-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8'])
                    ->columnSpanFull(),

                    ViewEntry::make('notation_entry')
                    ->label('Evaluation du projet')
                    ->view('components.lire_notation', fn(DemandeAccompagnement $record) => ['notation' => $record->notation])
                    ->columnSpanFull()
            ]);
    }
}
