<?php

namespace App\Filament\Admin\Resources\Notations\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NotationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Notation')
                    ->schema([
                        Select::make('demande_accompagnement_id')
                            ->label('Demande d\'accompagnement')
                            ->relationship('demandeAccompagnement', 'id')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->entrepreneur->nom.' - '.$record->programmeAccompagnement->nom_du_programme
                            ),

                        //                        Select::make('score')
                        //                            ->label('Score')
                        //                            ->options([
                        //                                1 => '1 - Très insuffisant',
                        //                                2 => '2 - Insuffisant',
                        //                                3 => '3 - Satisfaisant',
                        //                                4 => '4 - Bien',
                        //                                5 => '5 - Excellent',
                        //                            ])
                        //                            ->required(),
                        TextInput::make('score')
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Évaluations détaillées')
                    ->schema([
                        RichEditor::make('feedback')
                            ->label('Feedback'),

                        Textarea::make('observations')
                            ->label('Observations')
                            ->rows(4),

                        RichEditor::make('actions_correctives')
                            ->label('Actions correctives'),
                    ]),
            ]);
    }
}
