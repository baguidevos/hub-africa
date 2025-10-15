<?php

namespace App\Filament\Admin\Resources\TypeSaes\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TypeSaeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations du type de SAE')
                    ->schema([
                        TextInput::make('libelle')
                            ->label('Libellé')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ex: Incubateur, Accélérateur, Formation...'),

                        MarkdownEditor::make('description')
                            ->label('Description')
                            ->required()
                            ->placeholder('Décrivez ce type de SAE en détail...')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'link',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'codeBlock',
                                'heading',
                            ]),
                    ])
                    ->columnSpanFull()
                    ->columns(2),
            ]);
    }
}
