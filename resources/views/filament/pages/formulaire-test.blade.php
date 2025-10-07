<x-filament-panels::page>
    <div class="">
        <h2 class="text-xl font-semibold text-gray-700 mb-6">
            {{ $this->formulaire->title }}
        </h2>

        <p class="text-gray-500 mb-8">
            {{ $this->formulaire->description }}
        </p>

        {{ $this->form }}

        <div class="mt-6">
            <x-filament::button
                type="submit"
                form="submit"
                color="primary"
                wire:click="submit"
            >
                Envoyer ma réponse
            </x-filament::button>
        </div>
    </div>
</x-filament-panels::page>
