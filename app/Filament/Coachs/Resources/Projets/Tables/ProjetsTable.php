<?php

namespace App\Filament\Coachs\Resources\Projets\Tables;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas\LivrableProjetForm;
use App\Models\TypeLivrableEntrepreneur;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\Layout\View;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ProjetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                //
                View::make('filament.resources.projet_table_vue'),
            ])
            ->contentGrid(['xs' => 1, 'md' => 2, 'lg' => 3,])->extraAttributes(['class' => 'p-0'])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('jointure')
                    ->label("Joindre un livrable")
                    ->button()
                    ->schema(
                        [
                            Grid::make(3)
                                ->columnSpanFull()
                                ->components([
                                    TextInput::make('titre_livrable')
                                        ->label('Nom du livrable')
                                        ->required(),
                                    Select::make('type_livrable_entrepreneur_id')
                                        ->label('Type Livrable')
                                        ->searchable()
                                        ->reactive()
                                        ->options(TypeLivrableEntrepreneur::pluck('libelle', 'id'))
                                        ->belowContent(
                                            fn($get) =>
                                            TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire ? TextEntry::make('content')->hiddenLabel()->state('**Ce doc est obligatoire**')->color('danger') : ''
                                        )
                                        ->required(fn($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire),
                                    TextInput::make('lien_drive')
                                        ->nullable(),
                                ]),
                            FileUpload::make('chemin_livrable')
                                ->label('Livrable')
                                ->required()
                                ->live()
                                ->afterStateUpdated(fn($record) => dd($record))
                                ->directory(
                                    function ($record) {
                                        dd($record);
                                        if (Filament::getCurrentPanel()->getId() == "coachs") {
                                            $nom_sae = Auth::user()->sae->nom_sae;

                                            return "Livrable_projet/" . $nom_sae . "/";
                                        }
                                    }
                                )
                                ->columnSpanFull(),
                            //                TextInput::make('text_du_lien')
                            //                ->nullable(),
                        ]
                    ),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                //                BulkActionGroup::make([
                //                    DeleteBulkAction::make(),
                //                    ForceDeleteBulkAction::make(),
                //                    RestoreBulkAction::make(),
                //                ]),
            ]);
    }
}
