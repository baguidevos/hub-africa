<?php

namespace App\Filament\Coachs\Resources\Projets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return \App\Filament\Sae\Resources\Projets\Schemas\ProjetInfolist::configure($schema);
    }

    public static function getCustumTextEntry(string $field)
    {
        return  TextEntry::make($field)->inlineLabel()
            ->extraAttributes(['class' => "block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-800 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8"])
            ->extraEntryWrapperAttributes(['class' => "prose block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-500 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm"])
            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString($state))
            ->columnSpanFull();
    }
}
