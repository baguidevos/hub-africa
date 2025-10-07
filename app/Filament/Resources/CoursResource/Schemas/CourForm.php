<?php

namespace App\Filament\Resources\CoursResource\Schemas;

use App\Enums\NiveauAccompagnementEnum;
use App\Enums\TypeRessourceEnum;
use App\Models\Cour;
use App\Models\RessourceCour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Concerns\CanBeDivided;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;

class CourForm
{
    use CanBeDivided;

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nom_du_cours')
                    ->required(),
                Select::make('etape_accompagnement')
                    ->native(false)
                    ->options(NiveauAccompagnementEnum::class)
                    ->belowContent(
                        Html::make(str("**L'étudiant verra le cours uniquemant s'il est à cette étape**")
                            ->markdown()
                            ->sanitizeHtml())
                    )->required(),
                TextInput::make('lien_video')
                    ->label('Lien de la vidéo du cours'),

                MarkdownEditor::make('resume_du_cours')
                    ->columnSpanFull()
                    ->required(),

                Toggle::make('est_public')
                    ->label('Le cours est-il public ?'),

                Group::make([
                    Repeater::make('ressources')
                        ->addActionLabel('Ajouter une ressource')
                        ->relationship('ressources')
                        ->columnSpanFull()
                        ->table([
                            Repeater\TableColumn::make('chemin_de_la_ressource'),
                            Repeater\TableColumn::make('lien_drive_de_la_ressource'),
                            Repeater\TableColumn::make('type_de_la_ressource')
                        ])
                        ->schema([
                            FileUpload::make('chemin_de_la_ressource')
                                ->preserveFilenames()
                                ->directory(fn(?RessourceCour $record) => "cours/" . \Auth::user()->sae->nom_sae . $record?->cour?->nom_du_cours)
                                ->visibility('public')
                                ->disk('public')
                                ->label('Votre ressource'),
//                            Grid::make([
                            TextInput::make('lien_drive_de_la_ressource')
                                ->label('Lien drive de la ressource')
                                ->aboveContent(Html::make(str("**Si le ressource existe sur google drive, renseigner**")
                                    ->markdown())
                                ),
                            Select::make('type_de_la_ressource')
                                ->label('Types de la ressource')
                                ->native(false)
                                ->options(TypeRessourceEnum::class),
//                                ])
                        ])->defaultItems(0)
                        ->reorderable()
                    ->cloneable()
                ])->columnSpanFull()


            ]);
    }
}
