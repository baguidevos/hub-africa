<x-filament-panels::page>
    <div class="w-full space-y-8">
        {{-- Header Section --}}
        <div class=" dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 p-8">
            <div class="flex items-center gap-4 mb-4">
                <div class="p-3 bg-primary-50 dark:bg-primary-900/20 rounded-lg">
                    <x-heroicon-o-document-text class="w-8 h-8 text-primary-600 dark:text-primary-400" />
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white leading-tight">
                        {{ $this->formulaire->title }}
                    </h2>
                    @if ($this->formulaire->description)
                        <p class="text-gray-500 dark:text-gray-400 mt-1">
                            {{ $this->formulaire->description }}
                        </p>
                    @endif
                </div>
            </div>

            <div
                class="flex items-center gap-2 text-sm text-gray-400 dark:text-gray-500 border-t border-gray-100 dark:border-gray-800 pt-4 mt-6">
                <x-heroicon-m-information-circle class="w-4 h-4" />
                <span>Veuillez remplir tous les champs obligatoires marqués d'un astérisque (*).</span>
            </div>
        </div>

        {{-- Form Section --}}
        <div class="space-y-6">
            <form wire:submit="submit">
                {{ $this->form }}

                <div
                    class="mt-10 flex items-center justify-center sm:justify-end gap-3 border-t border-gray-100 dark:border-gray-800 pt-8">
                    <x-filament::button type="submit" color="primary" icon="heroicon-m-sparkles" size="lg"
                        class="px-8 shadow-md">
                        Soumettre ma réponse
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>
</x-filament-panels::page>
