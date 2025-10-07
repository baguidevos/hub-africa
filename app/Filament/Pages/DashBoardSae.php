<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Pages\Page;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DashBoardSae extends Dashboard
{
     use HasFiltersForm;
//    protected string $view = 'filament.pages.dash-board-sae';
    public static function canAccess(): bool
    {
        return !auth()->guest();
    }

      public function getColumns(): int | array
    {
        return [
            'sm' => 1,
            'md' => 2,
            'xl' => 4,
        ];
    }

    protected static ?int $sort = -15;
    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Filtres Dashboard')
                    ->schema([
                        DatePicker::make('startDate')
                            ->label('Date de début')
                            ->default(now()->subMonths(3)),

                        DatePicker::make('endDate')
                            ->label('Date de fin')
                            ->default(now()),
                    ])->columnSpanFull()
                    ->columns(2),
            ]);
    }
}
