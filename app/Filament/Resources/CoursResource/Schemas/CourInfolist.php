<?php

namespace App\Filament\Resources\CoursResource\Schemas;

use App\Filament\Infolists\Components\VideoPlayerEntry;
use App\Models\Cour;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Support\HtmlString;

class CourInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                self::getInfolistSchema()
            ]);
    }

    public static function getInfolistSchema()
    {
        return Grid::make(3)
            ->columnSpanFull()
            ->components([
                Grid::make(1)
                    ->columnOrder(3)
                    ->components([
                        Section::make()
                            ->compact()
                            ->heading('Infos générales')
                            ->columns(1)
                            ->components([
                                TextEntry::make('nom_du_cours')
//                ->alignCenter()
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('etape_accompagnement'),
                            ]),
                        Section::make('Les ressources')
                            ->compact()
                            ->components([
                                RepeatableEntry::make('ressources')
                                    ->hiddenLabel()
                                    ->components([
                                        TextEntry::make('chemin_de_la_ressource')
                                            ->hiddenLabel()
                                            ->label('Ressource')
                                            ->url(fn($record) => $record->chemin_de_la_ressource, shouldOpenInNewTab: true)
                                    ]),

                            ])
                    ]),
                Section::make('Contenu vidéo et texte')
                    ->columnSpan(2)
                    ->compact()
                    ->components([
                        VideoPlayerEntry::make('lien_video')
                            ->label('Video')
                            ->hiddenLabel()
                            ->alignCenter()
                            ->columnSpanFull(),

                        TextEntry::make('resume_du_cours')
                            ->columnSpanFull()
                            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString($state)),
                    ])->columns(2)
            ])

//                IconEntry::make('est_public')
//                    ->boolean(),
            ;
    }
}
