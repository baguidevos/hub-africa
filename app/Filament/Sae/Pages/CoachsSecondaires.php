<?php

namespace App\Filament\Sae\Pages;

use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Page;
use App\Models\User;
use App\Models\Sae;
use App\Services\AuthServices;
use App\Enums\StatutDemandeEnum;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use App\Mail\SecondaryCoachAccepted;
use Illuminate\Support\Facades\Mail;
use App\Filament\Traits\AuthTrait\AccessResourceTrait;

class CoachsSecondaires extends Page implements HasTable
{
    use InteractsWithTable;
    use AccessResourceTrait;


    protected static string|\BackedEnum|null $navigationIcon = Heroicon::UserGroup;
    protected static string|\UnitEnum|null $navigationGroup = 'Structure';

    protected static ?int $navigationSort = -8;


    protected string $view = 'filament.sae.pages.coachs-secondaires';

    protected static ?string $title = 'Coachs Secondaires';

    protected static ?string $navigationLabel = 'Coachs Secondaires';

    protected static ?string $slug = 'coachs-secondaires';

    public function table(Table $table): Table
    {
        $sae = AuthServices::AuthUserSae();

        return $table
            ->query(
                User::query()
                    ->whereHas('saesSecondaires', function (Builder $query) use ($sae) {
                        $query->where('sae_id', $sae->id);
                    })
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('saesSecondaires.pivot.is_active')
                    ->label('Statut')
                    ->badge()
                    ->getStateUsing(function ($record) use ($sae) {
                        $pivot = $record->saesSecondaires()->where('sae_id', $sae->id)->first()?->pivot;
                        return $pivot?->is_active ? 'Actif' : 'En attente';
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'Actif' => 'success',
                        'En attente' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Action::make('voir_profil')
                    ->label('Profil')
                    ->icon(Heroicon::Eye)
                    ->color('info')
                    ->button()
                    ->modalHeading(fn(User $record) => "Profil de {$record->getFilamentName()}")
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fermer')
                    ->slideOver()
                    ->modalWidth(Width::TwoExtraLarge)
                    ->schema(function (User $record) use ($sae) {
                        $pivot = $record->saesSecondaires()->where('sae_id', $sae->id)->first()?->pivot;

                        // Projets accompagnés
                        $projetsCount = $record->projets()->count();

                        // Demandes DemandeCoach
                        $demandesTotal = $record->demandesCoach()->count();
                        $demandesAcceptee = $record->demandesCoach()->where('statut', StatutDemandeEnum::Accepte->value)->count();
                        $demandesRefusee = $record->demandesCoach()->where('statut', StatutDemandeEnum::Refuse->value)->count();
                        $demandesEnAttente = $record->demandesCoach()->where('statut', StatutDemandeEnum::En_Attente->value)->count();

                        // SAEs principales
                        $saePrincipale = $record->sae?->nom_sae ?? '—';

                        // SAEs secondaires count
                        $saesSecondairesCount = $record->saesSecondaires()->wherePivot('is_active', true)->count();

                        // Statut dans cette SAE
                        $statutSae = $pivot?->is_active ? '✅ Actif' : '⏳ En attente de validation';
                        $rejointLe = $pivot?->created_at?->format('d/m/Y') ?? '—';

                        return [
                            Section::make('Identité')
                                ->columns(2)
                                ->schema([
                                    TextEntry::make('_name')
                                        ->label('Nom complet')
                                        ->state($record->getFilamentName()),
                                    TextEntry::make('_email')
                                        ->label('Email')
                                        ->state($record->email),
                                    TextEntry::make('_phone')
                                        ->label('Téléphone')
                                        ->state($record->numero_telephone ?? '—'),
                                    TextEntry::make('_sae_principale')
                                        ->label('SAE principale')
                                        ->state($saePrincipale),
                                ]),
                            Section::make('Appartenance à cette SAE')
                                ->columns(2)
                                ->schema([
                                    TextEntry::make('_statut_sae')
                                        ->label('Statut')
                                        ->state($statutSae),
                                    TextEntry::make('_rejoint_le')
                                        ->label('Demande reçue le')
                                        ->state($rejointLe),
                                ]),
                            Section::make('Activité de coaching')
                                ->columns(4)
                                ->schema([
                                    TextEntry::make('_projets')
                                        ->label('Projets accompagnés')
                                        ->state($projetsCount)
                                        ->badge()
                                        ->color('info'),
                                    TextEntry::make('_saes_secondaires')
                                        ->label('SAEs secondaires actives')
                                        ->state($saesSecondairesCount)
                                        ->badge()
                                        ->color('primary'),
                                    TextEntry::make('_demandes_total')
                                        ->label('Demandes soumises')
                                        ->state($demandesTotal)
                                        ->badge()
                                        ->color('gray'),
                                    TextEntry::make('_demandes_en_attente')
                                        ->label('En attente')
                                        ->state($demandesEnAttente)
                                        ->badge()
                                        ->color('warning'),
                                ]),
                            Section::make('Résultats des demandes')
                                ->columns(2)
                                ->schema([
                                    TextEntry::make('_demandes_acceptees')
                                        ->label('Demandes acceptées')
                                        ->state($demandesAcceptee)
                                        ->badge()
                                        ->color('success'),
                                    TextEntry::make('_demandes_refusees')
                                        ->label('Demandes refusées')
                                        ->state($demandesRefusee)
                                        ->badge()
                                        ->color('danger'),
                                ]),
                        ];
                    }),

                Action::make('accepter')
                    ->label('Accepter')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->hidden(function (User $record) use ($sae) {
                        $pivot = $record->saesSecondaires()->where('sae_id', $sae->id)->first()?->pivot;
                        return $pivot?->is_active;
                    })
                    ->action(function (User $record) use ($sae) {
                        $record->saesSecondaires()->updateExistingPivot($sae->id, [
                            'is_active' => true,
                        ]);

                        Mail::to($record->email)->send(new SecondaryCoachAccepted($record, $sae));

                        Notification::make()
                            ->title('Coach accepté')
                            ->success()
                            ->body("Le coach {$record->getFilamentName()} a été accepté et un e-mail lui a été envoyé.")
                            ->send();
                    }),

                Action::make('retirer')
                    ->label('Retirer')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (User $record) use ($sae) {
                        $record->saesSecondaires()->detach($sae->id);

                        Notification::make()
                            ->title('Coach retiré')
                            ->success()
                            ->body("Le coach {$record->getFilamentName()} a été retiré de vos coachs secondaires.")
                            ->send();
                    }),
            ])
            ->emptyStateHeading('Aucun coach secondaire pour le moment.');
    }
}
