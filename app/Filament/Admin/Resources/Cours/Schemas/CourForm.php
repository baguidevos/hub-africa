<?php

namespace App\Filament\Admin\Resources\Cours\Schemas;

use App\Enums\NiveauAccompagnementEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du cours')
                    ->schema([
                        Select::make('sae_id')
                            ->label('SAE')
                            ->relationship('sae', 'nom_sae')
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('nom_du_cours')
                            ->label('Nom du cours')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('lien_video')
                            ->label('Lien vidéo')
                            ->required()
                            ->url()
                            ->maxLength(255),

                        Select::make('etape_accompagnement')
                            ->native(false)
                            ->options(NiveauAccompagnementEnum::class)
                            ->belowContent(
                                Html::make(str("**L'étudiant verra le cours uniquemant s'il est à cette étape**")
                                    ->markdown()
                                    ->sanitizeHtml())
                            )->required(),
                        Toggle::make('est_public')
                            ->label('Cours public')
                            ->default(false),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Contenu')
                    ->schema([
                        RichEditor::make('resume_du_cours')
                            ->required()
                            ->toolbarButtons([
                                ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'clearFormatting', 'small', 'lead', 'highlight', 'horizontalRule'],
                                // ['bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link', 'textColor', 'clearFormatting', 'small', 'lead', 'highlight', 'horizontalRule'],
                                ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                                ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                                ['table', 'attachFiles'],
                                // ['table', 'grid', 'gridDelete', 'attachFiles'],
                                ['undo', 'redo'],
                            ]),
                    ])->columnSpanFull(),

                Section::make('Ressorces')
                    ->schema([
                        \App\Filament\Sae\Resources\CoursResource\Schemas\CourForm::getCourRessourceRepeter(),
                    ])->columnSpanFull(),

            ]);
    }
}
