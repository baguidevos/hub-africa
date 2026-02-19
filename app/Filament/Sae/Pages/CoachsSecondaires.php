<?php

namespace App\Filament\Sae\Pages;

use Filament\Actions\Action;
use Filament\Pages\Page;
use App\Models\User;
use App\Models\Sae;
use App\Services\AuthServices;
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
    protected static string | \UnitEnum | null $navigationGroup = 'Structure';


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
