<?php

namespace App\Enums\Form;

use Filament\Forms\Components\TextInput;

enum TypeQuestion : string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Select = 'select';
    case Checkbox = 'checkbox';
    case Radio = 'radio';
    // case Text = 'text';


    //  public function getLabel(): string
    // {
    //     return match ($this) {
    //         self::Réceptionné => 'Réceptionné',
    //         self::Traitement => 'Traitement',
    //         self::Prêt => 'Prêt',
    //         self::Livré => 'Livré',
    //         self::Annulé => 'Annulé',
    //     };
    // }

    public static function labels(): array
    {
        return [
            self::Text->value => 'Texte',
            self::Textarea->value => 'Zone de texte',
            self::Select->value => 'Sélection',
            self::Checkbox->value => 'Cases à cocher',
            self::Radio->value => 'Boutons radio',
        ];
    }

}
