<?php
namespace App\Filament\Resources\Forms\Pages;

use App\Filament\Resources\Forms\FormResource;
use App\Models\Form as ModelsForm;
use BackedEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page as PagesPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class FormulaireTest extends PagesPage
{
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-document-text';
    protected string $view = 'filament.pages.formulaire-test';
    protected static ?string $title = 'Remplir un formulaire';

    protected static string $resource = FormResource::class;


    public ModelsForm $formulaire;


    public ?array $data = [];

    public function mount(ModelsForm $record)
    {
        $this->formulaire = $record;

        $this->form->fill([
            'formulaire_id' => $this->formulaire->id,
        ]);
    }

    public function form(Schema $form): Schema
    {
        $formulaire = $this->formulaire ?? null;
        $schema = [];

        if ($formulaire) {
            foreach ($formulaire->corps_formulaire as $section) {
                $fields = [];

                foreach ($section['data']['fields_definition'] as $field) {
                    $type = $field['type'];
                    $data = $field['data'];

                    $fields[] = match ($type) {
                        'text' => Forms\Components\TextInput::make($data['id'])
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->minLength($data['validation']['min_length'] ?? null)
                            ->maxLength($data['validation']['max_length'] ?? null),

                        'textarea' => Forms\Components\Textarea::make($data['id'])
                            ->label($data['label'])
                            ->rows($data['rows'] ?? 3)
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->maxLength($data['validation']['max_length'] ?? null),

                        'email' => Forms\Components\TextInput::make($data['id'])
                            ->email()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false),

                        'number' => Forms\Components\TextInput::make($data['id'])
                            ->numeric()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false)
                            ->minValue($data['validation']['min'] ?? null)
                            ->maxValue($data['validation']['max'] ?? null)
                            ->step($data['validation']['step'] ?? 1),

                        'select' => Forms\Components\Select::make($data['id'])
                            ->label($data['label'])
                            ->native(false)
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false),

                        'radio' => Forms\Components\Radio::make($data['id'])
                            ->label($data['label'])
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false),

                        'checkbox' => Forms\Components\CheckboxList::make($data['id'])
                            ->label($data['label'])
                            ->options(collect($data['options'] ?? [])->pluck('label', 'value'))
                            ->required($data['is_required'] ?? false)
                            ->minItems($data['validation']['min_choices'] ?? null)
                            ->maxItems($data['validation']['max_choices'] ?? null),

                        'date' => Forms\Components\DatePicker::make($data['id'])
                        ->native(false)
                            ->label($data['label'])
                            ->required($data['is_required'] ?? false)
                            ->minDate($data['validation']['min_date'] ?? null)
                            ->maxDate($data['validation']['max_date'] ?? null),

                        'time' => Forms\Components\TimePicker::make($data['id'])
                        ->native(false)
                            ->label($data['label'])
                            ->required($data['is_required'] ?? false),

                        'file' => Forms\Components\FileUpload::make($data['id'])
                            ->label($data['label'])
                            ->multiple($data['multiple'] ?? false)
                            ->maxSize($data['validation']['max_size'] ?? null)
                            ->acceptedFileTypes(
                                collect($data['validation']['allowed_types'] ?? [])
                                    ->map(fn ($type) => '.' . $type)
                                    ->toArray()
                            )
                            ->required($data['is_required'] ?? false),

                        'url' => Forms\Components\TextInput::make($data['id'])->columnSpanFull()
                            ->url()
                            ->label($data['label'])
                            ->placeholder($data['placeholder'] ?? '')
                            ->required($data['is_required'] ?? false),

                        default => null,
                    };
                }

                $schema[] = Section::make($section['data']['nom_section'])
                ->collapsible()
                    ->schema($fields)
                    ->columnSpanFull();
            }
        }

        return $form
            ->schema($schema)
            ->statePath('data');
    }

    public function submit()
    {
        // Enregistrement de la réponse
        // Exemple : FormResponse::create([...])
        Notification::make()
            ->title('Formulaire soumis avec succès 🎉')
            ->success()
            ->send();
    }
}
