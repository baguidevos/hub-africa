@php

use App\Models\DemandeAccompagnement;
use App\Models\FormResponse;

if($record instanceof DemandeAccompagnement){
    $response = $record->formResponse;
    $form = $response?->form;
    $answers = $response?->formatted_answers ?? [];
}

if($record instanceof FormResponse){

    $response = $record;
    $form = $response?->form;
    $answers = $response?->formatted_answers ?? [];
}


@endphp

<div class="space-y-6">
    {{-- En-tête du formulaire --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                    <x-heroicon-o-clipboard-document-list class="w-6 h-6 text-blue-600 dark:text-blue-400" />
                </div>
                <div>
                    <h1 class="text-xl font-bold dark:text-white">
                        {{ $form?->title ?? 'Réponses au formulaire' }}
                    </h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Soumis le {{ $response?->submitted_at?->format('d/m/Y à H:i') ?? '—' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Liste des réponses --}}
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold dark:text-white pt-6">Détails des réponses</h3>
        </div>
        
        <div class="divide-y divide-gray-200 dark:divide-gray-700 py-6">
            @forelse($answers as $label => $value)
                <div class="px-6 py-4">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">
                        {{ $label }}
                    </dt>
                    <dd class="text-sm text-gray-100 dark:text-gray-100 whitespace-pre-line">
                        @if(filled($value))
                            {!! $value !!}
                        @else
                            <span class="text-gray-400 italic">Non renseigné</span>
                        @endif
                    </dd>
                </div>
            @empty
                <div class="px-6 py-12 text-center text-gray-500 italic">
                    Aucune donnée disponible pour ce formulaire.
                </div>
            @endforelse
        </div>
    </div>
</div>
