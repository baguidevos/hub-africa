<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                Votre Coach
            </h3>

            @if ($hasCoach)
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="font-medium text-gray-700 dark:text-gray-300">Nom:</span>
                        <span class="text-gray-900 dark:text-white">{{ $nomComplet }}</span>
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

                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <span class="text-gray-700 dark:text-gray-300">{{ $telephone }}</span>
                    </div>

                    <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600 dark:text-gray-400">
                                Projets accompagnés par le coach
                            </span>
                            <span class="text-xl font-bold text-primary-600">
                                {{ $nbProjets }}
                            </span>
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
