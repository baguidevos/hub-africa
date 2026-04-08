<?php

namespace App\Filament\Sae\Resources\Projets\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class ProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            //            Flex::make([
            //
            //                ImageEntry::make('logo')->circular()->disk('public'),
            //
            //                ImageEntry::make('affiche')->disk('public')
            //                ->columnSpanFull(),
            //            ])->columnSpanFull()->extraAttributes(['class' => 'justify-start items-center']),
            //
            //            TextEntry::make('nom_du_projet')
            //                ->inlineLabel()
            //                ->extraAttributes(['class' => 'underline'])
            //                ->size(TextSize::Large)
            //                ->weight(FontWeight::Bold),
            //            self::getCustumTextEntry('problematique'),
            //            self::getCustumTextEntry('presentation_produit_service'),
            //            self::getCustumTextEntry('segments_clients'),
            //            self::getCustumTextEntry('proposition_valeur'),
            //            self::getCustumTextEntry('domaine_projet'),
            //            self::getCustumTextEntry('resume_projet'),
            //            self::getCustumTextEntry('pitch_projet'),
            //            self::getCustumTextEntry('etape_actuelle'),
            //            self::getCustumTextEntry('prochaines_etapes'),
            //            self::getCustumTextEntry('ce_que_vous_avez_realise'),
            //            self::getCustumTextEntry('blocages'),
            ViewEntry::make('projet')
                ->view('components.vue-projet-entrepreneur', fn ($record) => compact('record'))
                ->extraAttributes(['class' => 'block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-800 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8'])
                ->columnSpanFull(),
        ]);
    }

    public static function getHtmlEntry($field) {}

    public static function getCustumTextEntry(string $field)
    {
        return TextEntry::make($field)->inlineLabel()
            ->extraAttributes(['class' => 'block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-800 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8'])
            ->extraEntryWrapperAttributes(['class' => 'prose block w-full max-w-none rounded-lg bg-gray-50 px-3 py-3 text-gray-500 shadow-sm ring-1 ring-gray-950/10 dark:prose-invert dark:bg-transparent dark:text-gray-400 dark:ring-white/10 sm:text-sm'])
            ->formatStateUsing(fn (string $state): HtmlString => new HtmlString($state))
            ->columnSpanFull();
    }
}
