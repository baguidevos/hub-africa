<?php

namespace App\Filament\Resources\Formulaires\Pages;

use App\Filament\Resources\Formulaires\FormulaireResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class CreateFormulaireCustom extends Page
{
    use InteractsWithRecord;

    protected static string $resource = FormulaireResource::class;

    protected string $view = 'filament.resources.formulaires.pages.create-formulaire-custom';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
