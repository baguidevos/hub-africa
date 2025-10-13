<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas;

use App\Models\TypeLivrableEntrepreneur;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LivrableProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                                fn ($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire ? TextEntry::make('content')->hiddenLabel()->state('**Ce doc est obligatoire**')->color('danger') : ''
                            )
                            ->required(fn ($get) => TypeLivrableEntrepreneur::find($get('type_livrable_entrepreneur_id'))?->est_obligatoire),
                        TextInput::make('lien_drive')
                            ->nullable(),
                    ]),
                FileUpload::make('chemin_livrable')
                    ->label('Livrable')
                    ->required()
                    ->preserveFilenames()
                    ->disk('public')
                    ->visibility('public')
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->directory(
                        function () {
                            //                            if (Filament::getCurrentPanel()->getId() == 'entrepreneur') {
                            $entrepreneur = Auth::guard('entrepreneur')->user();
                            $nom_sae = $entrepreneur->sae?->nom_sae;

                            return str($nom_sae)->slug().'/'.'Livrable_projet/'.$entrepreneur->nom_complet;
                            //                            }
                        }
                    )
                    ->deleteUploadedFileUsing(function ($file, $operation, $record) {

                        if($operation === 'edit')
                        {
                            $record->delete();

                            Notification::make()
                                ->title('Le livarable a été supprimé avec succès.')
                                ->success()
                                ->send();

                                redirect()->route('filament.entrepreneur.resources.livrable-projets.index');
                        }
                        Storage::disk('public')->delete($file);
                    })
                    ->columnSpanFull(),
                //                TextInput::make('text_du_lien')
                //                ->nullable(),
            ]);
    }
}
