<?php

namespace App\Filament\Sae\Resources\DemandeCoaches\Pages;

use App\Enums\StatutDemandeEnum;
use App\Filament\Sae\Resources\DemandeCoaches\DemandeCoachResource;
use App\Mail\DemandeCoachMailable;
use App\Models\DemandeCoach;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ManageDemandeCoaches extends ManageRecords
{
    protected static string $resource = DemandeCoachResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
   public function hasResourceBreadcrumbs(): bool
    {
        return true;
    }
    public static function getTableRecordActions(): array
    {
        return [
            Action::make('repondre')
                ->label('Répondre')
                ->icon(Heroicon::ChatBubbleLeftEllipsis)
                ->button()
                ->color(fn(DemandeCoach $record) => $record->statut === StatutDemandeEnum::En_Attente ? 'warning' : 'gray')
                ->disabled(fn(DemandeCoach $record) => $record->statut !== StatutDemandeEnum::En_Attente)
                ->schema([
                    Select::make('statut')
                        ->label('Décision')
                        ->options([
                            StatutDemandeEnum::Accepte->value => StatutDemandeEnum::Accepte->getLabel(),
                            StatutDemandeEnum::Refuse->value => StatutDemandeEnum::Refuse->getLabel(),
                        ])
                        ->required(),
                    MarkdownEditor::make('commentaire_responsable')
                        ->label('Commentaire (visible par le coach)')
                        ->required()
                        ->columnSpanFull(),
                ])
                ->action(function (DemandeCoach $record, array $data): void {
                    DB::transaction(function () use ($record, $data) {
                        $record->update([
                            'statut' => $data['statut'],
                            'commentaire_responsable' => $data['commentaire_responsable'],
                        ]);

                        // Si accepté : lier le coach au projet de l'entrepreneur
                        if ($data['statut'] === StatutDemandeEnum::Accepte->value) {
                            $projet = $record->entrepreneur->projet;

                            if ($projet) {
                                // Attacher le coach au projet s'il n'y est pas déjà
                                $projet->users()->syncWithoutDetaching([$record->coach_id]);

                                Notification::make()
                                    ->title('Demande acceptée')
                                    ->body("Le coach {$record->coach->getFilamentName()} a été associé au projet.")
                                    ->success()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title("L'entrepreneur n'a pas encore de projet")
                                    ->warning()
                                    ->send();
                            }
                        }

                        // Envoyer un email au coach
                        if ($record->coach->email) {
                            Mail::to($record->coach->email)
                                ->send(new DemandeCoachMailable($record->fresh(['coach', 'entrepreneur', 'sae']), 'replied'));
                        }
                    });
                }),
        ];
    }
}

