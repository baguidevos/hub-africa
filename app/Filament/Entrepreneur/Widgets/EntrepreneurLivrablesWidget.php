<?php

namespace App\Filament\Entrepreneur\Widgets;

use App\Filament\Entrepreneur\Resources\LivrableProjets\Tables\LivrableProjetsTable;
use App\Models\LivrableProjet;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class EntrepreneurLivrablesWidget extends BaseWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Vos livrables et évaluations';

    public function table(Table $table): Table
    {
        $projet_id = Auth::guard('entrepreneur')->user()->projet?->id;

        $table->query(
            LivrableProjet::query()->where('projet_id', $projet_id ?? -1)
        );

        return LivrableProjetsTable::configure($table);
    }
}
