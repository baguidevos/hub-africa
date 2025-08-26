<?php

namespace App\Helper;

use Filament\Forms\Components\RichEditor;

class CompoenentHelper
{
    public static function getRichEditorComponent(string $fieldName)
    {

        return RichEditor::make($fieldName)
            ->toolbarButtons([
                ['bold', 'italic', 'underline'],
                ['h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd'],
                ['bulletList', 'orderedList'],
                ['undo', 'redo'],
            ]);
    }

}
