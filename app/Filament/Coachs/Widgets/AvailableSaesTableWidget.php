<?php

namespace App\Filament\Coachs\Widgets;

use App\Filament\Sae\Pages\CoachsSecondaires;
use App\Filament\Sae\Resources\Users\UserResource;
use App\Models\Sae;
use App\Models\User;
use App\Mail\NewCoachDemandeAppartenance;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Enums\TypeUserEnum;

class AvailableSaesTableWidget extends BaseWidget
{
    protected static ?string $heading = 'Autres SAEs (Demander à rejoindre)';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $user = Auth::user();

        return $table
            ->query(
                Sae::query()
                    ->where('id', '!=', $user->sae_id) // Pas la SAE principale
                    ->whereDoesntHave('usersSecondaires', function ($query) use ($user) {
                        $query->where('users.id', $user->id); // Ni une SAE secondaire déjà demandée/acceptée
                    })
            )
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->circular()
                    ->label('Logo'),
                Tables\Columns\TextColumn::make('nom_sae')
                    ->label('Nom de la SAE')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nom_universite')
                    ->label('Université')
                    ->searchable()
                    ->sortable(),
            ])
            ->actions([
                Action::make('rejoindre')
                    ->label('Rejoindre')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Demander à rejoindre cette SAE')
                    ->modalDescription('Une demande sera envoyée au responsable de cette SAE.')
                    ->action(function (Sae $record) use ($user) {
                        // 1. Attacher l'utilisateur avec is_active = false
                        $record->usersSecondaires()->attach($user->id, [
                            'is_active' => false,
                            'role' => 'coach',
                            'date_debut' => now(),
                        ]);

                        // 2. Envoyer l'email au responsable de la SAE
                        if ($record->email_sae) {
                            Mail::to($record->email_sae)->send(new NewCoachDemandeAppartenance($user));
                        }

                        // 3. Envoyer une notification en base de données au responsable de la SAE
                        $responsables = User::where('sae_id', $record->id)
                            ->whereHas('typeUser', function ($query) {
                            $query->where('libelle', TypeUserEnum::Responsable->value);
                        })
                            ->get();

                        foreach ($responsables as $responsable) {
                            Notification::make()
                                ->title('Nouvelle demande d\'appartenance')
                                ->body("Le coach {$user->getFilamentName()} souhaite rejoindre votre SAE en tant que coach secondaire.")
                                ->icon('heroicon-o-user-plus')
                                ->color('info')
                                ->actions([
                                    Action::make('voir')
                                        ->label('Gérer les accès')
                                        ->url(fn() =>CoachsSecondaires::getUrl(panel:'saes')), // À adapter si besoin vers la page de gestion des users du panel SAE
                                ])
                                ->sendToDatabase($responsable);
                        }

                        Notification::make()
                            ->title('Demande envoyée')
                            ->success()
                            ->body("Votre demande pour rejoindre {$record->nom_sae} a été transmise au responsable.")
                            ->send();
                    }),
            ])
            ->emptyStateHeading('Aucune autre SAE disponible.');
    }
}
