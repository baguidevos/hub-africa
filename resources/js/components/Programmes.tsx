import React from 'react';
import { Link } from '@inertiajs/react';
import { Calendar, Building2, Clock, ArrowRight, Sparkles } from 'lucide-react';

interface Sae {
    id: number;
    nom_sae: string;
    logo?: string;
    nom_universite?: string;
}

interface Programme {
    id: number;
    nom_du_programme: string;
    description?: string;
    debut_inscription?: string;
    fin_inscription?: string;
    date_debut?: string;
    date_fin?: string;
    sae?: Sae;
}

interface ProgrammesProps {
    programmes?: Programme[];
}

export default function Programmes({ programmes = [] }: ProgrammesProps) {
    if (!programmes || programmes.length === 0) {
        return null;
    }

    return (
        <section className="py-24 px-6 lg:px-16 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-16">
                    <span className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-lime-400/20 text-lime-800 text-xs font-bold uppercase tracking-wider mb-4">
                        <Sparkles className="w-3.5 h-3.5" />
                        Appels à candidature
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-extrabold text-gray-900 mb-6 tracking-tight">
                        Programmes d'<span className="text-lime-600">Accompagnement</span>
                    </h2>
                    <p className="text-lg sm:text-xl text-gray-600 max-w-3xl mx-auto">
                        Rejoignez nos programmes d'incubation pour accélérer votre projet avec des coachs experts et des structures d'accompagnement de pointe.
                    </p>
                </div>

                {/* Grid */}
                <div className="grid md:grid-cols-3 gap-8">
                    {programmes.map((prog) => (
                        <div 
                            key={prog.id}
                            className="bg-white rounded-3xl border border-gray-200/80 p-7 shadow-sm hover:shadow-xl hover:border-lime-400/80 transition duration-300 flex flex-col justify-between group"
                        >
                            <div>
                                <div className="flex items-center justify-between gap-2 mb-4">
                                    <span className="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">
                                        <span className="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        Inscriptions Ouvertes
                                    </span>
                                    {prog.sae && (
                                        <span className="text-xs font-medium text-gray-500 truncate max-w-[140px]">
                                            {prog.sae.nom_sae}
                                        </span>
                                    )}
                                </div>

                                <h3 className="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-primary transition">
                                    {prog.nom_du_programme}
                                </h3>

                                <p className="text-sm text-gray-600 line-clamp-3 mb-6 leading-relaxed">
                                    {prog.description || "Rejoignez ce programme d'accompagnement pour propulser votre startup."}
                                </p>
                            </div>

                            <div>
                                <div className="p-3.5 bg-gray-50 rounded-2xl space-y-1.5 mb-6 text-xs text-gray-600 border border-gray-100">
                                    <div className="flex items-center justify-between">
                                        <span className="flex items-center gap-1.5 text-gray-500">
                                            <Calendar className="w-3.5 h-3.5 text-lime-600" />
                                            Fin inscriptions :
                                        </span>
                                        <span className="font-bold text-gray-800">
                                            {prog.fin_inscription || 'Bientôt'}
                                        </span>
                                    </div>
                                </div>

                                <div className="flex items-center gap-2 pt-2">
                                    <Link
                                        href={`/programme/${prog.id}`}
                                        className="flex-1 inline-flex items-center justify-center py-2.5 px-3 rounded-xl font-semibold text-xs bg-gray-100 text-gray-700 hover:bg-gray-200 transition"
                                    >
                                        En savoir plus
                                    </Link>
                                    <a
                                        href="/entrepreneur/login"
                                        className="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl font-bold text-xs bg-lime-400 text-black hover:bg-lime-500 shadow-md shadow-lime-400/20 transition duration-200"
                                    >
                                        <span>Postuler</span>
                                        <ArrowRight className="w-3.5 h-3.5" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>

                {/* View all button */}
                <div className="text-center mt-12">
                    <Link
                        href="/programmes"
                        className="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-gray-900 text-white font-bold text-sm hover:bg-gray-800 transition shadow-lg"
                    >
                        <span>Voir tous les programmes</span>
                        <ArrowRight className="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </section>
    );
}
