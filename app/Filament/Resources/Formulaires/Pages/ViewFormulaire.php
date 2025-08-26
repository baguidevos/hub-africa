<?php

namespace App\Filament\Resources\Formulaires\Pages;

use App\Filament\Resources\Formulaires\FormulaireResource;
use App\Filament\Resources\Formulaires\Schemas\FormulaireForm;
use App\Filament\Resources\Formulaires\Schemas\FormulaireInfolist;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;

class ViewFormulaire extends Page implements HasTable, HasSchemas,HasInfolists
{
    use InteractsWithRecord, InteractsWithTable,  InteractsWithSchemas, InteractsWithInfolists;

    protected static string $resource = FormulaireResource::class;

    protected string $view = 'filament.resources.formulaires.pages.view-formulaire';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
//        $this->form->fill();
    }


    public static function infolist(Schema $schema): Schema
    {
        return FormulaireInfolist::configure($schema);
    }
}
