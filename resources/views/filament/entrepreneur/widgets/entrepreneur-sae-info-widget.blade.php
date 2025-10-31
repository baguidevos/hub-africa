<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Votre SAE
            </h3>

            @if ($hasSae)
                <div class="space-y-4">
                    @if ($logo)
                        <div class="flex justify-center">
                            <img src="{{ asset('storage/' . $logo) }}" alt="Logo {{ $nom }}"
                                class="h-20 w-auto object-contain">
                        </div>
                    @endif

                    <div class="space-y-3">
                        <div>
                            <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nom du SAE
                            </span>
                            <span class="text-gray-900 dark:text-white font-semibold">
                                {{ $nom }}
                            </span>
                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Université
                            </span>
                            <span class="text-gray-900 dark:text-white">
                                {{ $universite }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $email }}" class="text-primary-600 hover:underline">
                                {{ $email }}
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-6">
                    <p class="text-gray-500 dark:text-gray-400">{{ $message }}</p>
                </div>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
