<?php

namespace App\Helper;

use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Html;
use Filament\Tables\Columns\TextColumn;

class CompoenentHelper
{
    public static function getRichEditorComponent(string $fieldName)
    {

        return RichEditor::make($fieldName)
            ->toolbarButtons([
                ['bold', 'italic', 'underline','details'],
                ['h1','h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd', 'highlight'],
                ['link','bulletList', 'orderedList'],
                ['undo', 'redo'],
            ]);
    }


    public static function htmlTableColumn(string $fieldName)
    {
        return TextColumn::make($fieldName)
            ->formatStateUsing(fn($state) => Html::make(str($state)->limit(50)->sanitizeHtml()));
    }

}
