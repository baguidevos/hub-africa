

<div>
    <div class="max-w-3xl mx-auto px-4">
    {{-- ✅ FORMULAIRE SOUMIS --}}
    @if($submitted)
        <div class="bg-white rounded-xl shadow-lg p-8 text-center">
            <div class="mb-6">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                {{ $this->getConfirmationMessage() }}
            </h2>

            <p class="text-gray-600 mb-6">
                Votre réponse a été enregistrée avec succès.
            </p>

            @if($form->getSettingsWithDefaults()['redirect_url'])
                <a href="{{ $form->getSettingsWithDefaults()['redirect_url'] }}"
                   class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    Continuer
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @endif
        </div>
    @else
        {{-- ✅ EN-TÊTE DU FORMULAIRE --}}
        <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
            <div class="border-l-4 border-blue-500 pl-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    {{ $form->title }}
                </h1>

                @if($form->description)
                    <p class="text-lg text-gray-600 leading-relaxed">
                        {{ $form->description }}
                    </p>
                @endif
            </div>

            {{-- ✅ BARRE DE PROGRESSION --}}
            @if($this->shouldShowProgressBar())
                <div class="mt-6">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Progression</span>
                        <span>{{ $this->getProgressPercentage() }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="progress-bar bg-blue-600 h-2 rounded-full"
                             style="width: {{ $this->getProgressPercentage() }}%"></div>
                    </div>
                </div>
            @endif
        </div>
@ds($form->fields)
        {{-- ✅ FORMULAIRE PRINCIPAL --}}
        <form wire:submit.prevent="submit" class="space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="space-y-8">
                    {{-- ✅ RENDU DYNAMIQUE DES CHAMPS JSON --}}
                    @foreach($form->fields as $field)
                        <div class="form-field" data-field-id="{{ $field['id'] }}">
                            {{-- Libellé du champ --}}
                            <label class="form-label">
                                {{ $field['data']['label'] }}
                                @if($field['is_required'] ?? false)
                                    <span class="text-red-500 ml-1">*</span>
                                @endif
                            </label>

                            {{-- Texte d'aide --}}
                            @if($field['help_text'] ?? false)
                                <p class="form-help mb-3">{{ $field['help_text'] }}</p>
                            @endif

                            {{-- ✅ RENDU SELON LE TYPE DE CHAMP JSON --}}
                            @switch($field['type'])
                                {{-- CHAMP TEXTE --}}
                                @case('text')
                                @case('email')
                                @case('url')
                                    <input type="{{ $field['type'] }}"
                                           wire:model.lazy="responses.{{ $field['id'] }}"
                                           placeholder="{{ $field['placeholder'] ?? '' }}"
                                           {{-- class="form-input @error("responses."{{ $field['id'] }}") error @enderror" --}}
                                           @if($field['validation']['min_length'] ?? false) minlength="{{ $field['validation']['min_length'] }}" @endif
                                           @if($field['validation']['max_length'] ?? false) maxlength="{{ $field['validation']['max_length'] }}" @endif>
                                    @break

                                {{-- CHAMP NOMBRE --}}
                                @case('number')
                                    <input type="number"
                                           wire:model.lazy="responses.{{ $field['id'] }}"
                                           placeholder="{{ $field['placeholder'] ?? '' }}"
                                           {{-- class="form-input @error('responses.'.$field['id']) error @enderror" --}}
                                           @if($field['validation']['min'] ?? false) min="{{ $field['validation']['min'] }}" @endif
                                           @if($field['validation']['max'] ?? false) max="{{ $field['validation']['max'] }}" @endif
                                           @if($field['validation']['step'] ?? false) step="{{ $field['validation']['step'] }}" @endif>
                                    @break

                                {{-- ZONE DE TEXTE --}}
                                @case('textarea')
                                    <textarea wire:model.lazy="responses.{{ $field['id'] }}"
                                              placeholder="{{ $field['placeholder'] ?? '' }}"
                                              rows="{{ $field['rows'] ?? 4 }}"
                                              {{-- class="form-input @error('responses.'.$field['id']) error @enderror" --}}
                                              @if($field['validation']['max_length'] ?? false) maxlength="{{ $field['validation']['max_length'] }}" @endif></textarea>
                                    @break

                                {{-- LISTE DÉROULANTE --}}
                                @case('select')
                                    <select wire:model="responses.{{ $field['id'] }}"
                                            class="form-input @error('responses.'.$field['id']) error @enderror">
                                        <option value="">Choisir une option...</option>
                                        @foreach($field['options'] ?? [] as $option)
                                            <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @break

                                {{-- BOUTONS RADIO --}}
                                @case('radio')
                                    <div class="space-y-3">
                                        @foreach($field['options'] ?? [] as $option)
                                            <label class="form-option @if(($responses[$field['id']] ?? '') === $option['value']) selected @endif">
                                                <input type="radio"
                                                       wire:model="responses.{{ $field['id'] }}"
                                                       value="{{ $option['value'] }}"
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                                <span class="ml-3 text-gray-700">{{ $option['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @break

                                {{-- CASES À COCHER --}}
                                @case('checkbox')
                                    <div class="space-y-3">
                                        @foreach($field['options'] ?? [] as $index => $option)
                                            @php
                                                $isChecked = is_array($responses[$field['id']] ?? null) &&
                                                           in_array($option['value'], $responses[$field['id']]);
                                            @endphp
                                            <label class="form-option @if($isChecked) selected @endif">
                                                <input type="checkbox"
                                                       wire:model="responses.{{ $field['id'] }}"
                                                       value="{{ $option['value'] }}"
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <span class="ml-3 text-gray-700">{{ $option['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @break

                                {{-- CHAMP DATE --}}
                                @case('date')
                                    <input type="date"
                                           wire:model="responses.{{ $field['id'] }}"
                                           class="form-input @error('responses.'.$field['id']) error @enderror"
                                           @if($field['validation']['min_date'] ?? false) min="{{ $field['validation']['min_date'] }}" @endif
                                           @if($field['validation']['max_date'] ?? false) max="{{ $field['validation']['max_date'] }}" @endif>
                                    @break

                                {{-- CHAMP HEURE --}}
                                @case('time')
                                    <input type="time"
                                           wire:model="responses.{{ $field['id'] }}"
                                           class="form-input @error('responses.'.$field['id']) error @enderror">
                                    @break

                                {{-- CHAMP FICHIER --}}
                                @case('file')
                                    <div class="file-upload-wrapper">
                                        <input type="file"
                                               wire:model="responses.{{ $field['id'] }}"
                                               class="form-input @error('responses.'.$field['id']) error @enderror"
                                               @if($field['validation']['allowed_types'] ?? false)
                                                   accept=".{{ implode(',.', $field['validation']['allowed_types']) }}"
                                               @endif
                                               @if($field['multiple'] ?? false) multiple @endif>

                                        @if($field['validation']['max_size'] ?? false)
                                            <p class="form-help">
                                                Taille maximum: {{ $field['validation']['max_size'] }}Ko
                                            </p>
                                        @endif

                                        @if($field['validation']['allowed_types'] ?? false)
                                            <p class="form-help">
                                                Types autorisés: {{ implode(', ', $field['validation']['allowed_types']) }}
                                            </p>
                                        @endif

                                        {{-- Prévisualisation du fichier --}}
                                        @if($responses[$field['id']] ?? false)
                                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                                <div class="flex items-center space-x-3">
                                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                    </svg>
                                                    <span class="text-sm text-gray-700">
                                                        {{ $responses[$field['id']]->getClientOriginalName() }}
                                                    </span>
                                                    <span class="text-xs text-gray-500">
                                                        ({{ number_format($responses[$field['id']]->getSize() / 1024, 1) }}Ko)
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @break

                                @default
                                    <p class="text-red-500 text-sm">Type de champ non supporté: {{ $field['type'] }}</p>
                            @endswitch

                            {{-- ✅ AFFICHAGE DES ERREURS --}}
                            {{-- @error('responses.'$field['id'])
                                <p class="form-error">{{ $message }}</p>
                            @enderror --}}
                        </div>
                    @endforeach
                </div>

                {{-- ✅ ERREUR GÉNÉRALE DE SOUMISSION --}}
                {{-- @error('submission')
                    <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <p class="text-red-800">{{ $message }}</p>
                    </div>
                @enderror --}}

                {{-- ✅ BOUTON DE SOUMISSION --}}
                <div class="mt-8 flex justify-end">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            wire:target="submit"
                            class="inline-flex items-center px-8 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">

                        <span wire:loading.remove wire:target="submit">
                            Soumettre le formulaire
                        </span>

                        <span wire:loading wire:target="submit" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Envoi en cours...
                        </span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
     <script>
        // Auto-save si activé
        document.addEventListener('livewire:init', () => {
            // Gestion des fichiers drag & drop
            document.querySelectorAll('input[type="file"]').forEach(input => {
                const wrapper = input.closest('.file-upload-wrapper');
                if (!wrapper) return;

                wrapper.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    wrapper.classList.add('drag-over');
                });

                wrapper.addEventListener('dragleave', () => {
                    wrapper.classList.remove('drag-over');
                });

                wrapper.addEventListener('drop', (e) => {
                    e.preventDefault();
                    wrapper.classList.remove('drag-over');

                    if (e.dataTransfer.files.length > 0) {
                        input.files = e.dataTransfer.files;
                        input.dispatchEvent(new Event('change'));
                    }
                });
            });
        });

        // Sauvegarde automatique des réponses en localStorage
        function autoSaveResponses() {
            const formData = {};
            document.querySelectorAll('[wire\\:model^="responses."]').forEach(input => {
                const fieldId = input.getAttribute('wire:model').replace('responses.', '');

                if (input.type === 'checkbox') {
                    if (!formData[fieldId]) formData[fieldId] = [];
                    if (input.checked) {
                        formData[fieldId].push(input.value);
                    }
                } else if (input.type === 'radio') {
                    if (input.checked) {
                        formData[fieldId] = input.value;
                    }
                } else {
                    formData[fieldId] = input.value;
                }
            });

            localStorage.setItem('form_responses_' + window.location.pathname, JSON.stringify(formData));
        }

        // Restaurer les réponses depuis localStorage
        function restoreResponses() {
            const saved = localStorage.getItem('form_responses_' + window.location.pathname);
            if (!saved) return;

            try {
                const formData = JSON.parse(saved);
                Object.keys(formData).forEach(fieldId => {
                    const value = formData[fieldId];
                    const inputs = document.querySelectorAll(`[wire\\:model="responses.${fieldId}"]`);

                    inputs.forEach(input => {
                        if (input.type === 'checkbox') {
                            input.checked = Array.isArray(value) && value.includes(input.value);
                        } else if (input.type === 'radio') {
                            input.checked = input.value === value;
                        } else {
                            input.value = value;
                        }
                    });
                });
            } catch (e) {
                console.error('Erreur lors de la restauration des réponses:', e);
            }
        }

        // Nettoyer localStorage après soumission
        document.addEventListener('livewire:init', () => {
            Livewire.on('form-submitted', () => {
                localStorage.removeItem('form_responses_' + window.location.pathname);
            });
        });

        // Initialiser au chargement
        document.addEventListener('DOMContentLoaded', () => {
            restoreResponses();

            // Auto-save toutes les 10 secondes
            setInterval(autoSaveResponses, 10000);
        });
    </script>
</div>

