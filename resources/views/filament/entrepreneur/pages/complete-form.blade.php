<div>
    <x-filament-panels::page>
        <div class="space-y-6">
            {{-- En-tête informatif --}}
            <div class="bg-primary-50 dark:bg-primary-900/20 p-4 rounded-lg border border-primary-200 dark:border-primary-700">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 flex-1">
                        <h3 class="text-sm font-medium text-primary-800 dark:text-primary-200">
                            Formulaire obligatoire
                        </h3>
                        <div class="mt-2 text-sm text-primary-700 dark:text-primary-300">
                            <p>
                                Vous devez compléter ce formulaire avant de pouvoir accéder à votre panel.
                                Il est lié à votre demande d'accompagnement pour le programme :
                                <strong>{{ $demande->programmeAccompagnement->nom_du_programme }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Formulaire --}}
            <form wire:submit="submit">
                {{ $this->form }}

                <div class="mt-6 flex justify-end">
                    <x-filament::button type="submit" size="lg">
                        Soumettre le formulaire
                    </x-filament::button>
                </div>
            </form>
        </div>
    </x-filament-panels::page>
</div>
