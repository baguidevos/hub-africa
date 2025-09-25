<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Formulaires\Schemas\FormulaireForm;
use App\Models\Formulaire;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class FormulairePage extends Page
{
    protected string $view = 'filament.pages.formulaire-page';
    protected static string | UnitEnum | null $navigationGroup = 'Appels a candidature';
    protected static string | BackedEnum | null $navigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $navigationLabel = 'Formulaire';


    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return !Auth::guest();
    }

    public function mount(): void
    {
        $this->form->fill($this->getRecord()?->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return FormulaireForm::configure($schema)
            ->record($this->getRecord())
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['sae_id'] = Auth::user()->sae->id;

        $record = $this->getRecord();

        if (! $record) {
            $record = new Formulaire();
        }

        $record->fill($data);
        $record->save();

        if ($record->wasRecentlyCreated) {
            $this->form->record($record)->saveRelationships();
        }

        Notification::make()
            ->success()
            ->title('Saved')
            ->send();
    }

    public function getRecord(): ?Formulaire
    {
        // ds(Formulaire::where('sae_id', Auth::user()->sae->id)->get(), Auth::user()->sae->id);
        return Formulaire::query()
            ->where('sae_id', Auth::user()->sae->id)
            ->first();
    }
}
