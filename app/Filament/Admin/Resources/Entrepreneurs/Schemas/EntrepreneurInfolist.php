<?php
namespace App\Filament\Admin\Resources\Entrepreneurs\Schemas;


use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EntrepreneurInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->numeric(),
                TextEntry::make('nom'),
                TextEntry::make('prenom'),
                TextEntry::make('genre'),
                TextEntry::make('telephone'),
                TextEntry::make('profession'),
                TextEntry::make('nationalite'),
                TextEntry::make('adresse'),
                TextEntry::make('pays_residence'),
                TextEntry::make('statut_professionnel'),
                TextEntry::make('niveau_etude'),
                TextEntry::make('domaine_etude'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('deleted_at')
                    ->dateTime(),
            ]);
    }
}
