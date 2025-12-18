  <div x-transition>
        <div
            class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 [&>ol]:list-decimal  [&>ul]:list-disc [&>ol>li]:pl-8 [&>ul>li]:pl-8">
            <!-- resources/views/notations/show.blade.php -->
            <div class="max-w-3xl mx-auto rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold">
                        Évaluation d'accompagnement
                    </h2>
                    <span class="text-xs text-gray-500">
                        <x-filament::badge color="info" size="lg">
                            ID Demande: {{ optional($notation?->demandeAccompagnement)->id ?? '—' }}
                        </x-filament::badge>
                    </span>
                </div>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <div class="text-xs font-semibold tracking-wide text-gray-500 uppercase mb-2">Score</div>
                        <div class="mt-1">
                            <span
                                class="inline-flex items-center rounded-md bg-gray-100 px-2 py-1 text-sm font-medium text-gray-800">
                                {{ $notation?->score }}
                            </span>
                        </div>
                    </div>


                </div>

                <div class="mt-6">
                    {{-- <div class="text-xs font-semibold tracking-wide text-gray-500 uppercase mb-2">Feedback</div> --}}
                    {{-- <div
                        class="mt-2 rounded-lg p-4 prose prose-sm max-w-none border border-gray-600">
                    </div> --}}
                    <div class="mb-4">
                        <x-filament::section>
                            <x-slot name="heading">
                                FeedBack
                            </x-slot>

                            <x-slot name="description">
                                Feedback du responsable sur le projet
                            </x-slot>

                            @if (filled($notation?->feedback))
                                {!! $notation->feedback !!}
                            @else
                                <p class="text-gray-500 italic">—</p>
                            @endif

                        </x-filament::section>
                    </div>
                </div>

                <div class="mt-6">
                    {{-- <div class="text-xs font-semibold tracking-wide text-gray-500 uppercase mb-2">Observations</div> --}}
                    {{-- <div
                        class="mt-2 rounded-lg p-4 whitespace-pre-line border border-gray-600">
                    </div> --}}
                    <x-filament::section>
                        <x-slot name="heading">
                            Observations
                        </x-slot>

                        <x-slot name="description">
                            Observation de responsable de la structure
                        </x-slot>

                        {{ filled($notation?->observations) ? $notation?->observations : '—' }}

                    </x-filament::section>
                </div>

                <div class="mt-6">
                    {{-- <div class="text-xs font-semibold tracking-wide text-gray-500 uppercase mb-2">Actions correctives
                    </div> --}}
                    {{-- <div class="mt-2 rounded-lg p-4 prose prose-sm max-w-none border border-gray-600">
                    </div> --}}
                    <x-filament::section>
                        <x-slot name="heading">
                            Actions correctives
                        </x-slot>

                        <x-slot name="description">
                            Les actions a entreprendre pour améliorer son projet
                        </x-slot>

                        @if (filled($notation?->actions_correctives))
                            {!! $notation->actions_correctives !!}
                        @else
                            <p class="text-gray-500 italic">—</p>
                        @endif

                    </x-filament::section>
                </div>
            </div>

        </div>
    </div>
