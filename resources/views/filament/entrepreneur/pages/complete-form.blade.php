<x-filament-panels::page>
    <div class="w-full space-y-8">
        {{-- Header Section --}}
        <div class=" dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8">
            <div class="flex items-start gap-5">
                <div class="hidden sm:block p-4 bg-primary-50 dark:bg-primary-900/20 rounded-xl">
                    <x-heroicon-o-document-check class="w-10 h-10 text-primary-600 dark:text-primary-400" />
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <span
                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400">
                            Action Requise
                        </span>
                        <span class="text-gray-300 dark:text-gray-700">|</span>
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ $demande->programmeAccompagnement->nom_du_programme }}
                        </span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white leading-tight mb-3">
                        {{ $formulaire->title ?? 'Compléter votre formulaire' }}
                    </h2>

                    @if ($formulaire->description)
                        <p class="text-gray-500 dark:text-gray-400 max-w-3xl">
                            {{ $formulaire->description }}
                        </p>
                    @endif

                    <div
                        class="mt-6 p-4 bg-gray-50 dark:bg-gray-800/50 rounded-lg border border-gray-100 dark:border-gray-700 text-sm italic text-primary-700 dark:text-primary-400">
                        "Vous devez compléter ce formulaire avant de pouvoir accéder à votre panel entrepreneur. Ces
                        informations sont cruciales pour le suivi de votre accompagnement."
                                <strong>{{ $demande->programmeAccompagnement->nom_du_programme }}</strong>

                    </div>
                </div>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="space-y-6">
            <form wire:submit="submit">
                {{ $this->form }}

                <div
                    class="mt-16 flex items-center justify-center sm:justify-end gap-3 border-t border-gray-100 dark:border-gray-800 pt-8">
                    <x-filament::button type="submit" color="primary" icon="heroicon-m-check-badge" size="lg"
                        class="px-10 shadow-md">
                        Soumettre mon dossier
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament-panels::page>
