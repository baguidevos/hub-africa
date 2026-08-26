import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import { 
    Search, 
    Calendar, 
    Building2, 
    Clock, 
    ArrowRight, 
    CheckCircle2, 
    XCircle,
    Filter
} from 'lucide-react';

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
    etat_de_fermeture: boolean;
    is_open: boolean;
    sae?: Sae;
    has_form: boolean;
}

interface AllProgrammesProps {
    programmes: Programme[];
    saes: { id: number; nom_sae: string }[];
    filters: {
        search?: string;
        sae_id?: string | number;
        status?: string;
    };
}

export default function AllProgrammes({ programmes = [], saes = [] }: AllProgrammesProps) {
    const [searchTerm, setSearchTerm] = useState('');
    const [selectedSae, setSelectedSae] = useState<string>('all');
    const [statusFilter, setStatusFilter] = useState<string>('all');

    const filteredProgrammes = programmes.filter((prog) => {
        const matchesSearch = searchTerm === '' ||
            prog.nom_du_programme.toLowerCase().includes(searchTerm.toLowerCase()) ||
            (prog.description && prog.description.toLowerCase().includes(searchTerm.toLowerCase())) ||
            (prog.sae && prog.sae.nom_sae.toLowerCase().includes(searchTerm.toLowerCase()));

        const matchesSae = selectedSae === 'all' || (prog.sae && String(prog.sae.id) === String(selectedSae));

        const matchesStatus = statusFilter === 'all' ||
            (statusFilter === 'open' && prog.is_open) ||
            (statusFilter === 'closed' && !prog.is_open);

        return matchesSearch && matchesSae && matchesStatus;
    });

    return (
        <div className="min-h-screen bg-gray-50 flex flex-col justify-between font-sans">
            <Head title="Programmes d'Accompagnement - Hub-Africa" />
            
            <AppBar showBackButton={false} />

            <main className="pt-28 pb-20 px-6 lg:px-12 flex-grow">
                <div className="max-w-7xl mx-auto space-y-12">
                    
                    {/* Hero Header */}
                    <div className="text-center max-w-3xl mx-auto space-y-4">
                        <span className="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-lime-400/20 text-lime-800 text-xs font-bold uppercase tracking-wider">
                            🚀 Opportunités & Appels à candidature
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-extrabold text-gray-900 tracking-tight">
                            Programmes d'<span className="text-lime-600">Accompagnement</span>
                        </h1>
                        <p className="text-base sm:text-lg text-gray-600">
                            Explorez les programmes d'incubation et d'accélération proposés par les structures partenaires et postulez directement en ligne.
                        </p>
                    </div>

                    {/* Filtres et Recherche */}
                    <div className="bg-white rounded-2xl p-4 sm:p-6 border border-gray-200/80 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
                        
                        {/* Champ Recherche */}
                        <div className="relative w-full md:w-96">
                            <Search className="w-5 h-5 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" />
                            <input
                                type="text"
                                placeholder="Rechercher un programme, un mot-clé..."
                                value={searchTerm}
                                onChange={(e) => setSearchTerm(e.target.value)}
                                className="w-full pl-11 pr-4 py-2.5 rounded-xl border border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20 outline-none text-sm text-gray-900 transition"
                            />
                        </div>

                        {/* Filtres rapides */}
                        <div className="flex flex-wrap items-center gap-3 w-full md:w-auto">
                            {/* Filtre SAE */}
                            <div className="flex items-center gap-2">
                                <Building2 className="w-4 h-4 text-gray-400 hidden sm:block" />
                                <select
                                    value={selectedSae}
                                    onChange={(e) => setSelectedSae(e.target.value)}
                                    className="px-3.5 py-2.5 rounded-xl border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-primary outline-none"
                                >
                                    <option value="all">Toutes les structures (SAE)</option>
                                    {saes.map((sae) => (
                                        <option key={sae.id} value={sae.id}>{sae.nom_sae}</option>
                                    ))}
                                </select>
                            </div>

                            {/* Filtre Statut */}
                            <div className="flex rounded-xl bg-gray-100 p-1 border border-gray-200">
                                <button
                                    onClick={() => setStatusFilter('all')}
                                    className={`px-3 py-1.5 text-xs font-semibold rounded-lg transition ${statusFilter === 'all' ? 'bg-white text-gray-900 shadow-xs' : 'text-gray-600 hover:text-gray-900'}`}
                                >
                                    Tous
                                </button>
                                <button
                                    onClick={() => setStatusFilter('open')}
                                    className={`px-3 py-1.5 text-xs font-semibold rounded-lg transition ${statusFilter === 'open' ? 'bg-emerald-500 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900'}`}
                                >
                                    Ouverts
                                </button>
                                <button
                                    onClick={() => setStatusFilter('closed')}
                                    className={`px-3 py-1.5 text-xs font-semibold rounded-lg transition ${statusFilter === 'closed' ? 'bg-gray-800 text-white shadow-xs' : 'text-gray-600 hover:text-gray-900'}`}
                                >
                                    Clôturés
                                </button>
                            </div>
                        </div>
                    </div>

                    {/* Grille des Programmes */}
                    {filteredProgrammes.length > 0 ? (
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                            {filteredProgrammes.map((prog) => (
                                <div 
                                    key={prog.id}
                                    className="bg-white rounded-3xl border border-gray-200/80 p-6 sm:p-7 shadow-sm hover:shadow-md hover:border-lime-400/60 transition duration-300 flex flex-col justify-between group"
                                >
                                    <div>
                                        {/* Header carte */}
                                        <div className="flex items-center justify-between gap-2 mb-4">
                                            <span className={`inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full ${
                                                prog.is_open 
                                                    ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                                                    : 'bg-gray-100 text-gray-600'
                                            }`}>
                                                <span className={`w-1.5 h-1.5 rounded-full ${prog.is_open ? 'bg-emerald-500' : 'bg-gray-400'}`}></span>
                                                {prog.is_open ? 'Inscriptions ouvertes' : 'Clôturé'}
                                            </span>

                                            {prog.sae && (
                                                <span className="text-xs font-medium text-gray-500 truncate max-w-[150px]">
                                                    {prog.sae.nom_sae}
                                                </span>
                                            )}
                                        </div>

                                        {/* Titre */}
                                        <h3 className="text-xl font-bold text-gray-900 mb-3 group-hover:text-brand-primary transition">
                                            {prog.nom_du_programme}
                                        </h3>

                                        {/* Description courte */}
                                        <p className="text-sm text-gray-600 line-clamp-3 mb-6 leading-relaxed">
                                            {prog.description || "Aucune description détaillée n'a été fournie pour ce programme d'accompagnement."}
                                        </p>
                                    </div>

                                    <div>
                                        {/* Dates clés */}
                                        <div className="p-3.5 bg-gray-50 rounded-2xl space-y-2 mb-6 border border-gray-100 text-xs text-gray-600">
                                            <div className="flex items-center justify-between">
                                                <span className="flex items-center gap-1.5 text-gray-500">
                                                    <Calendar className="w-3.5 h-3.5 text-lime-600" />
                                                    Inscriptions :
                                                </span>
                                                <span className="font-semibold text-gray-800">
                                                    {prog.debut_inscription || '-'} au {prog.fin_inscription || '-'}
                                                </span>
                                            </div>

                                            {prog.date_debut && (
                                                <div className="flex items-center justify-between border-t border-gray-200/60 pt-2">
                                                    <span className="flex items-center gap-1.5 text-gray-500">
                                                        <Clock className="w-3.5 h-3.5 text-indigo-600" />
                                                        Début programme :
                                                    </span>
                                                    <span className="font-semibold text-gray-800">
                                                        {prog.date_debut}
                                                    </span>
                                                </div>
                                            )}
                                        </div>

                                        {/* Boutons d'action */}
                                        <div className="flex items-center gap-2 pt-2">
                                            <Link
                                                href={`/programme/${prog.id}`}
                                                className="flex-1 inline-flex items-center justify-center py-2.5 px-3 rounded-xl font-semibold text-xs bg-gray-100 text-gray-700 hover:bg-gray-200 transition"
                                            >
                                                En savoir plus
                                            </Link>
                                            {prog.is_open ? (
                                                <a
                                                    href="/entrepreneur/login"
                                                    className="flex-1 inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl font-bold text-xs bg-lime-400 text-black hover:bg-lime-500 shadow-sm shadow-lime-400/20 transition duration-200"
                                                >
                                                    <span>Postuler</span>
                                                    <ArrowRight className="w-3.5 h-3.5" />
                                                </a>
                                            ) : (
                                                <span className="flex-1 inline-flex items-center justify-center py-2.5 px-3 rounded-xl font-semibold text-xs bg-gray-50 text-gray-400 border border-gray-100">
                                                    Clôturé
                                                </span>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    ) : (
                        <div className="bg-white rounded-3xl border border-gray-200 p-12 text-center max-w-lg mx-auto shadow-sm">
                            <div className="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-4">
                                <Filter className="w-8 h-8" />
                            </div>
                            <h3 className="text-lg font-bold text-gray-900 mb-1">Aucun programme trouvé</h3>
                            <p className="text-sm text-gray-500 mb-6">
                                Aucun programme ne correspond à vos critères de recherche actuels.
                            </p>
                            <button
                                onClick={() => {
                                    setSearchTerm('');
                                    setSelectedSae('all');
                                    setStatusFilter('all');
                                }}
                                className="px-5 py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-gray-800 transition"
                            >
                                Réinitialiser les filtres
                            </button>
                        </div>
                    )}

                </div>
            </main>

            <Footer mail={null} />
        </div>
    );
}
