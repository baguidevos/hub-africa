<?php

namespace App\Filament\Resources\CoursResource\Schemas;

use App\Enums\NiveauAccompagnementEnum;
use App\Enums\TypeRessourceEnum;
use App\Models\RessourceCour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Concerns\CanBeDivided;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\Types\Self_;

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

                RichEditor::make('resume_du_cours')
                    ->toolbarButtons([
                        ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link',  'clearFormatting', 'small', 'lead', 'highlight', 'horizontalRule'],
                        // ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'textColor', 'clearFormatting', 'small', 'lead', 'highlight', 'horizontalRule'],
                        ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                        ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                        ['table', 'attachFiles'],
                        // ['table', 'grid', 'gridDelete', 'attachFiles'],
                        ['undo', 'redo'],
                    ])
    //                 ->textColors([
    //     '#ef4444' => 'Red',
    //     '#10b981' => 'Green',
    //     '#0ea5e9' => 'Sky',
    // ])
                    ->columnSpanFull()
                    ->required(),

                Toggle::make('est_public')
                    ->label('Le cours est-il public ?'),

                self::getCourRessourceRepeter()

            ]);
    }

    public static function getCourRessourceRepeter()
    {
        return Group::make([
            Repeater::make('ressources')
                ->hiddenLabel()
                ->addActionLabel('Ajouter une ressource')
                ->relationship('ressources')
                ->columnSpanFull()
                ->table([
                    Repeater\TableColumn::make('choisir la ressource (Ficher)'),
                    Repeater\TableColumn::make('Lien drive de la ressource'),
                    Repeater\TableColumn::make('type de la ressource'),
                ])
                ->schema([
                    FileUpload::make('chemin_de_la_ressource')
                        ->preserveFilenames()
                        ->directory(fn (?RessourceCour $record) =>
                            str(Auth::user()->sae->nom_sae)
                                ->slug()
                            ->append('/Cours'.$record?->cour?->nom_du_cours)
                        )
                        ->visibility('public')
                        ->disk('public')
                        ->acceptedFileTypes(['application/pdf', 'application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                        ->label('Votre ressource'),
                    //                            Grid::make([
                    TextInput::make('lien_drive_de_la_ressource')
                        ->label('Lien drive de la ressource')
                        ->aboveContent(Html::make(str('**Si le ressource existe sur google drive, renseigner**')
                            ->markdown())
                        ),
                    Select::make('type_de_la_ressource')
                        ->label('Types de la ressource')
                        ->native(false)
                        ->options(TypeRessourceEnum::class),
                    //                                ])
                ])->defaultItems(0)
                ->reorderable()
                ->cloneable(),
        ])->columnSpanFull();
    }
}
