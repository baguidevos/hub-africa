{{-- resources/views/filament/resources/sae-resource/pages/custom-view.blade.php --}}

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Hero Header --}}
        <div class=" rounded-3xl p-8 lg:p-10 shadow-sm dark:border-0 border border-gray-200 relative overflow-hidden">
            {{-- Decorative Blurs --}}
            <div class="absolute top-0 right-0 w-64 h-64 bg-yellow-400/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-600/5 rounded-full translate-y-1/3 -translate-x-1/4 blur-2xl"></div>

            <div class="relative flex flex-col lg:flex-row gap-8 items-start">
                {{-- Logo --}}
                <div class="w-24 h-24 lg:w-32 lg:h-32  rounded-2xl dark:border-0 border border-gray-200 p-4 shadow-sm flex-shrink-0">
                    <img src="{{ $record->logoUrl }}" alt="{{ $record->nom_sae }}" class="w-full h-full object-contain">
                </div>

                <div class="flex-1">
                    {{-- Badges --}}
                    <div class="flex flex-wrap items-center gap-3 mb-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-400  text-xs font-bold uppercase tracking-wider shadow-sm">
                            <x-heroicon-o-trophy class="w-3 h-3 mr-1.5" />
                            SAE Certifiée
                        </span>
                        @foreach($record->typeSaes ?? [] as $type)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-medium dark:border-0 border border-gray-200">
                                {{ $type->libelle }}
                            </span>
                        @endforeach
                    </div>

                    {{-- Title --}}
                    <h1 class="text-3xl lg:text-4xl font-bold  mb-2">
                        {{ $record->nom_sae }}
                    </h1>

                    {{-- Meta Info --}}
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 text-gray-600 mb-6">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-academic-cap class="w-4 h-4 text-indigo-600" />
                            <span class="font-medium">{{ $record->nom_universite }}</span>
                        </div>
                        <div class="hidden sm:block w-1 h-1 rounded-full bg-gray-300"></div>
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-envelope class="w-4 h-4 text-yellow-500" />
                            <span>{{ $record->email_sae }}</span>
                        </div>
                    </div>

                    {{-- Stats Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Entrepreneurs --}}
                        <div class=" p-6 rounded-2xl dark:border-0 border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-yellow-400/30 transition-colors">
                            <div class="w-12 h-12 bg-yellow-400/10 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-yellow-400 group-hover:text-white transition-colors">
                                <x-heroicon-o-users class="w-5 h-5" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold ">{{ $record->entrepreneurs2_count ?? 0 }}</div>
                                <div class="text-sm font-medium text-gray-500">Entrepreneurs</div>
                            </div>
                        </div>

                        {{-- Programmes --}}
                        <div class=" p-6 rounded-2xl dark:border-0 border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-yellow-400/30 transition-colors">
                            <div class="w-12 h-12 bg-yellow-400/10 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-yellow-400 group-hover:text-white transition-colors">
                                <x-heroicon-o-squares-2x2 class="w-5 h-5" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold ">{{ $record->programme_accompagnements_count ?? 0 }}</div>
                                <div class="text-sm font-medium text-gray-500">Programmes</div>
                            </div>
                        </div>

                        {{-- Projets --}}
                        <div class=" p-6 rounded-2xl dark:border-0 border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-yellow-400/30 transition-colors">
                            <div class="w-12 h-12 bg-yellow-400/10 rounded-xl flex items-center justify-center text-indigo-600 group-hover:bg-yellow-400 group-hover:text-white transition-colors">
                                <x-heroicon-o-briefcase class="w-5 h-5" />
                            </div>
                            <div>
                                <div class="text-2xl font-bold ">{{ $record->projets_count ?? 0 }}</div>
                                <div class="text-sm font-medium text-gray-500">Projets</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Main Content --}}
            <div class="lg:col-span-2 space-y-8">
                {{-- Description --}}
                <section class=" rounded-2xl p-8 shadow-sm dark:border-gray-600 border border-gray-200">
                    <h2 class="text-xl font-bold  mb-6 flex items-center gap-3">
                        <div class="p-2 bg-indigo-600/10 rounded-lg text-indigo-600">
                            <x-heroicon-o-building-office-2 class="w-5 h-5" />
                        </div>
                        À propos de la structure
                    </h2>
                    <div class="prose prose-lg text-gray-600 max-w-none leading-relaxed">
                        {!! $record->description !!}
                    </div>
                </section>

                {{-- Vision & Mission Grid --}}
                <div class="grid md:grid-cols-2 gap-6">
                    {{-- Vision --}}
                    <div class=" rounded-2xl p-8 shadow-sm dark:border-gray-600 border border-gray-200 h-full hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-yellow-400/10 rounded-lg text-indigo-600">
                                <x-heroicon-o-eye class="w-5 h-5" />
                            </div>
                            <h3 class="text-xl font-bold ">Notre Vision</h3>
                        </div>
                        <div class="text-gray-600 leading-relaxed prose prose-sm max-w-none">
                            {!! $record->vision !!}
                        </div>
                    </div>

                    {{-- Mission --}}
                    <div class=" rounded-2xl p-8 shadow-sm dark:border-gray-600 border border-gray-200 h-full hover:shadow-md transition-shadow">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="p-2 bg-yellow-400/10 rounded-lg text-indigo-600">
                                <x-heroicon-o-flag class="w-5 h-5" />
                            </div>
                            <h3 class="text-xl font-bold ">Notre Mission</h3>
                        </div>
                        <div class="text-gray-600 leading-relaxed prose prose-sm max-w-none">
                            {!! $record->mission !!}
                        </div>
                    </div>
                </div>

                {{-- Objectifs --}}
                <section class=" rounded-2xl p-8 shadow-sm dark:border-gray-600 border border-gray-200">
                    <h2 class="text-xl font-bold  mb-6 flex items-center gap-3">
                        <div class="p-2 bg-yellow-400/10 rounded-lg text-indigo-600">
                            <x-heroicon-o-check-circle class="w-5 h-5" />
                        </div>
                        Nos Objectifs
                    </h2>
                    <div class="prose prose-lg text-gray-600 max-w-none leading-relaxed">
                        {!! $record->objectifs !!}
                    </div>
                </section>

                {{-- Projects Section --}}
                <section>
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold ">Projets Accompagnés</h2>
                        <span class="px-3 py-1 bg-indigo-600 text-white rounded-full text-sm font-medium">
                            {{ $record->projets->count() }} projets
                        </span>
                    </div>

                    @if($record->projets_count > 0)
                        <div class="grid md:grid-cols-2 gap-6">
                            @foreach($record->projets as $projet)
                                <a href="{{ route('filament.partenaire.resources.projets.view', $projet) }}" 
                                   class="group  rounded-2xl dark:border-gray-600 border border-gray-200 p-6 hover:shadow-lg hover:border-yellow-400/50 transition-all duration-300 block h-full">
                                    
                                    <div class="flex items-start justify-between mb-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-600/5 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                            {{ $projet->domaine_projet }}
                                        </span>
                                        <span class="text-xs font-medium text-gray-500 flex items-center gap-1.5">
                                            <div class="w-1.5 h-1.5 rounded-full bg-yellow-400"></div>
                                            {{ $projet->niveau_accompagnement }}
                                        </span>
                                    </div>

                                    <h4 class="text-lg font-bold  mb-2 group-hover:text-indigo-600 transition-colors line-clamp-1">
                                        {{ $projet->nom_du_projet }}
                                    </h4>

                                    <div class="text-gray-600 text-sm mb-6 line-clamp-2 leading-relaxed">
                                        {!! Str::limit(strip_tags($projet->resume_projet), 120) !!}
                                    </div>

                                    <div class="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">
                                                {{ substr($projet->entrepreneur->nom ?? 'E', 0, 1) }}
                                            </div>
                                            <span class="text-xs font-medium text-gray-600">
                                                {{ $projet->entrepreneur->nom ?? 'Entrepreneur' }}
                                            </span>
                                        </div>
                                        <div class="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-yellow-400 group-hover:text-indigo-600 transition-all">
                                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class=" rounded-2xl p-12 text-center dark:border-gray-600 border border-gray-200 border-dashed">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                <x-heroicon-o-briefcase class="w-8 h-8 text-gray-300" />
                            </div>
                            <h3 class="text-lg font-medium  mb-1">Aucun projet pour le moment</h3>
                            <p class="text-gray-500">Cette structure n'a pas encore de projets visibles.</p>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Contact Card --}}
                <div class=" rounded-2xl p-6 shadow-sm dark:border-gray-600 border border-gray-200 lg:sticky lg:top-24">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6">Contact & Services</h3>

                    <div class="space-y-6">
                        <div>
                            <div class="text-sm font-medium  mb-2 flex items-center gap-2">
                                <x-heroicon-o-squares-2x2 class="w-4 h-4 text-yellow-500" />
                                Services proposés
                            </div>
                            <div class="text-sm text-gray-600 dark:bg-transparent bg-gray-50 p-4 rounded-xl leading-relaxed border-l-4 border-yellow-400">
                                {!! $record->services !!}
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div class="space-y-3">
                            <a href="mailto:{{ $record->email_sae }}" 
                               class="flex items-center justify-center w-full px-4 py-3 bg-yellow-400  font-bold rounded-xl hover:bg-yellow-400/90 transition-all shadow-sm shadow-yellow-400/20">
                                <x-heroicon-o-envelope class="w-4 h-4 mr-2" />
                                Contacter par email
                            </a>
                            <button type="button"
                                    class="flex items-center justify-center w-full px-4 py-3  border-2 border-indigo-600 text-indigo-600 font-bold rounded-xl hover:bg-indigo-600 hover:text-white transition-all">
                                Rejoindre la structure
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>