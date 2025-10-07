<?php

namespace App\Filament\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;
use Filament\Support\Enums\Width;

class PdfDisplayEntry extends Entry
{
    protected string $view = 'filament.infolists.components.pdf-display-entry';

    protected Width | string | Closure | null $maxWidth = Width::Full;
}
