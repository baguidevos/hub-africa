<?php

namespace App\Filament\Partenaire\Resources\Saes\Tables;

use App\Models\DocumentsSae;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class SaeDocumentsTable
{
    public static function configure(Table $table): Table
    {
    
        return $table
        ->modifyQueryUsing(function ($query) {
            $query->where('est_public', true);
        })
            ->columns([
                Stack::make([
                    ImageColumn::make('image')
                        ->getStateUsing(function (DocumentsSae $record): string {
                            $fileExtension = pathinfo($record->chemin_document, PATHINFO_EXTENSION);

                            return match ($fileExtension) {
                                'docx', 'doc' => asset('images/icon/doc.png'),
                                'pdf' => asset('images/icon/pdf1.png'),
                                'xls', 'xlsx' => asset('images/icon/xls.png'),
                                'png', 'jpg', 'jpeg' => asset('images/icon/image.png'),
                                default => asset('images/icon/default.png'),
                            };
                        })
                        ->alignCenter()
                        ->imageSize(100),
                    TextColumn::make('titre_document')
                        ->weight(FontWeight::ExtraBold)
                        ->alignCenter(),
                    TextColumn::make('typeDocumentSae.libelle')
                        ->size('xs')
                        ->color('gray')
                        ->alignCenter(),
                ])
                    ->alignCenter()
                    ->alignment(Alignment::Center)
            ])
            ->recordActionsAlignment('center')
            ->contentGrid([
                'md' => 4,
                'xl' => 6,
            ])
            ->emptyStateHeading('Aucun document à ce jour')
            ->recordActions([
                Action::make('telecharger')
                    ->label('Télécharger')
                    ->hiddenLabel()
                    ->link()
                    ->button()
                    ->color('warning')
                    ->tooltip('Télécharger')
                    ->icon(Heroicon::ArrowDownTray)
                    ->extraAttributes(['download' => true])
                    ->action(fn(DocumentsSae $record) => Storage::disk('public')->download($record->chemin_document)),
               
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // 
                ]),
            ]);
    }
}
