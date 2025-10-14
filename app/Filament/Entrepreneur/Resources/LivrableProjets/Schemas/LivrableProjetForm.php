<?php

namespace App\Filament\Entrepreneur\Resources\LivrableProjets\Schemas;

use App\Helper\CompoenentHelper;
use App\Helper\GlobalFunctions;
use App\Models\TypeLivrableEntrepreneur;
use Filament\Facades\Filament;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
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

                CompoenentHelper::getFileUploadComponent(fieldName: 'chemin_livrable', directory: GlobalFunctions::getEntrepreneurLivrablePath(), disk: 'public')
                    ->required()
                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->columnSpanFull()
                    ->deleteUploadedFileUsing(function ($file, $operation, $record) {

                        if ($operation === 'edit') {
                            $record->delete();

                            Notification::make()
                                ->title('Le livarable a été supprimé avec succès.')
                                ->success()
                                ->send();

                            redirect()->route('filament.entrepreneur.resources.livrable-projets.index');
                        }
                        Storage::disk('public')->delete($file);
                    }),
            ]);
    }
}
