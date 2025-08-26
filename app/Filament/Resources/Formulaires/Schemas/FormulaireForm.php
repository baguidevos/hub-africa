<?php

namespace App\Filament\Resources\Formulaires\Schemas;

use App\Enums\Form\TypeQuestion;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class FormulaireForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
//            Grid::make(1)
//                ->schema(components: [
            Fieldset::make('En-tête')
                ->schema([
                    TextInput::make('titre_formulaire')->label('Titre du formulaire')->required(),
//                            Toggle::make('a_image')->label('Ajouter une image')
//                                ->reactive()
//                                ->required()
//                                ->default(false)
//                                ->dehydrated(false),
                    Toggle::make('a_des_fichiers')
                        ->label('Ajouter des fichiers téléchargeables')
                        ->reactive()
                        ->default(false)
                        ->dehydrated(false),
                    Grid::make(2)
                        ->schema([
                            FileUpload::make('image')
                                ->label('Image')
                                ->helperText('Ajouter une image votre formulaire'),

                            FileUpload::make('fichiers')->label('Fichiers')
                                ->helperText('Ajouter des fichiers dans votre formulaire')
                                ->multiple()
                                ->visibleJs(<<<'JS'
                                    $get('a_des_fichiers')
                                JS
                                )
//                        ->hidden(fn(Get $get) => !$get('a_des_fichiers'))
                        ]),
                ])->columnSpanFull(),
//                ]),
            MarkdownEditor::make('description')
                ->label('Description')
                ->toolbarButtons([
                    ['bold', 'italic', 'strike', 'link'],
                    ['heading'],
                    ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                    ['table', 'attachFiles'],
                    ['undo', 'redo'],
                ])
                ->columnSpanFull(),

            Repeater::make('sections')
                ->required()
                ->hiddenLabel()
                ->addActionLabel('Définir les differentes sections ici')
                ->skipRenderAfterStateUpdated()
                ->label('Les différentes sections que contiendra votre formulaire')
                ->table([
                    Repeater\TableColumn::make('section')
                ])
                ->schema([
                    TextInput::make('section')
                        ->required(false)
                        ->extraAttributes(['class' => 'text-xs'])
                        ->hiddenLabel(),
                ])->columns(2)
                ->columnSpanFull(),
            Builder::make('corps')
                ->label('Structure du formulaire')
                ->addActionLabel('Ajouter une section')
//                ->default([])
                ->required()
                ->blocks([
                    Builder\Block::make('section')
                        ->label('Section')
//                        ->default([])
                        ->schema([
                            Builder::make('Question')
                                ->collapsible()
                                ->blocks([
                                    Builder\Block::make('question')
                                        ->label('Question')
                                        ->schema([
                                            Grid::make(3)->schema([
                                                TextInput::make('titre_question')
                                                    ->label('Intitulé de la question')
                                                    ->required(),

                                                Select::make('type')
                                                    ->options(TypeQuestion::labels())
                                                    ->label('Type de champ')
                                                    ->required()
                                                    ->reactive(),
                                                Toggle::make('obligatoire')
                                                    ->label('Question obligatoire ?')
                                                    ->skipRenderAfterStateUpdated()
                                                    ->inline(false)
                                                    ->required(false),
                                            ])->extraAttributes(['classs' => 'align-center']),
                                            TextInput::make('response')
                                                ->label('Réponse')
                                                ->visibleJs(<<<'JS'
                                                        $get('type') === 'text'
                                                    JS
                                                ),
                                            Textarea::make('response')
                                                ->autosize()
                                                ->label('Réponse')
                                                ->visibleJs(<<<'JS'
                                                        $get('type') === 'textarea'
                                                    JS
                                                ),

                                            Repeater::make('options')
                                                ->hiddenLabel()
                                                ->skipRenderAfterStateUpdated()
//                                              ->label('Options')
                                                ->table([
                                                    Repeater\TableColumn::make('Options')
                                                ])
                                                ->schema([
//                                                  TextInput::make('label'),
                                                    TextInput::make('Options')->required(false)->extraAttributes(['class' => 'text-xs'])->hiddenLabel(),
                                                ])->columns(2)
                                                ->visibleJs(<<<'JS'
                                                        ['checkbox', 'radio', 'select'].includes($get('type'))
                                                    JS
                                                )->columns(1),
                                        ])
                                ])
                        ])->columnSpanFull()
                ])->columnSpanFull()


        ]);

    }
}
