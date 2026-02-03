<?php

namespace App\Helper;

use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Html;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CompoenentHelper
{
    public static function getRichEditorComponent(string $fieldName)
    {

        return MarkdownEditor::make($fieldName)
            // ->toolbarButtons([
            //     ['bold', 'italic', 'underline', 'details'],
            //     ['h1', 'h2', 'h3', 'alignStart', 'alignCenter', 'alignEnd', 'highlight'],
            //     ['link', 'bulletList', 'orderedList'],
            //     ['undo', 'redo'],
            // ])
            ;
    }

    public static function htmlTableColumn(string $fieldName)
    {
        return TextColumn::make($fieldName)
            ->formatStateUsing(fn ($state) => Html::make(str($state)->limit(50)->sanitizeHtml()));
    }



    public static function getFileUploadComponent(string $fieldName,Closure $directory, string $disk)
    {

        return FileUpload::make($fieldName)
            ->label('Livrable')
            ->preserveFilenames()
            ->disk($disk)
            ->visibility('public')
            ->directory($directory);

    }
}
