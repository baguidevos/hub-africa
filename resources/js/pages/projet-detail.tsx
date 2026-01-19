import { Head, Link } from '@inertiajs/react';
import AppBar from '@/components/AppBar';
import Footer from '@/components/Footer';
import { ArrowLeft, Calendar, Briefcase, Target, Lightbulb, Users, Rocket, Mail, CheckCircle2 } from 'lucide-react';

interface ProjetDetailData {
    id: number;
    titre: string;
    description: string;
    problematique: string;
    segments_clients: string;
    proposition_valeur: string;
    pitch_projet: string;
    domaine: string;
    etape: string;
    progress: number;
    image: string;
    entrepreneur: {
        id: number | null;
        nom: string;
        email: string | null;
        profession: string;
        sae: {
            id: number;
            nom: string;
            universite: string;
        } | null;
    };
    created_at: string | null;
    updated_at: string | null;
}

interface ProjetDetailPageProps {
    projet: ProjetDetailData;
}

export default function ProjetDetailPage({ projet }: ProjetDetailPageProps) {
    if (!projet) {
        return (
            <div className="min-h-screen bg-gray-50 font-sans">
                <AppBar />
                <div className="min-h-[60vh] flex items-center justify-center px-6">
                    <div className="max-w-md w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                        <div className="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <Briefcase className="w-8 h-8 text-gray-400" />
                        </div>
                        <h2 className="text-2xl font-bold text-gray-900 mb-3">Projet non trouvé</h2>
                        <p className="text-gray-600 mb-8">Le projet que vous recherchez n'existe pas ou a été supprimé.</p>
                        <Link
                            href="/projets"
                            className="inline-flex items-center justify-center px-6 py-3 bg-brand-secondary text-white font-medium rounded-xl hover:bg-opacity-90 transition-all duration-200 w-full"
                        >
                            <ArrowLeft className="w-4 h-4 mr-2" />
                            Retour aux projets
                        </Link>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50 font-sans selection:bg-brand-secondary selection:text-white">
            <Head title="Détail du Projet" />
            <AppBar />

            <main className="pt-24 pb-16">
                <div className="max-w-7xl mx-auto px-6 lg:px-8">



                    {/* Project Header */}
                    <div className="mb-12">
                        <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-8">
                            <div className="flex-1">
                                <div className="flex flex-wrap items-center gap-3 mb-4">
                                    <span className="inline-flex items-center px-3 py-1 rounded-full bg-brand-secondary/10 text-brand-secondary text-xs font-bold uppercase tracking-wider">
                                        {projet.domaine}
                                    </span>
                                    <span className="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-bold uppercase tracking-wider">
                                        {projet.etape}
                                    </span>
                                </div>
                                <h1 className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6" dangerouslySetInnerHTML={{ __html: projet.titre }} />
                                <div className="flex items-center gap-3 text-gray-600">
                                    <div className="w-10 h-10 rounded-full bg-brand-secondary text-white flex items-center justify-center font-bold text-lg">
                                        {projet.entrepreneur.nom.charAt(0)}
                                    </div>
                                    <div>
                                        <p className="text-sm text-gray-500">Porté par</p>
                                        <p className="font-semibold text-gray-900">{projet.entrepreneur.nom}</p>
                                    </div>
                                </div>
                            </div>

                            {/* Progress Card */}
                            <div className="flex items-center gap-5 bg-white p-5 rounded-2xl shadow-sm border border-gray-100 min-w-[240px]">
                                <div className="flex-1">
                                    <div className="text-sm text-gray-500 font-medium mb-1">Progression globale</div>
                                    <div className="text-3xl font-bold text-brand-secondary">{projet.progress}%</div>
                                </div>
                                <div className="relative w-16 h-16">
                                    <svg className="w-full h-full transform -rotate-90">
                                        <circle cx="32" cy="32" r="28" stroke="#F3F4F6" strokeWidth="6" fill="transparent" />
                                        <circle
                                            cx="32"
                                            cy="32"
                                            r="28"
                                            stroke="#2F3284"
                                            strokeWidth="6"
                                            fill="transparent"
                                            strokeDasharray={175.9}
                                            strokeDashoffset={175.9 - (175.9 * projet.progress) / 100}
                                            strokeLinecap="round"
                                        />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="grid lg:grid-cols-3 gap-8 lg:gap-12">
                        {/* Main Content - Left Column */}
                        <div className="lg:col-span-2 space-y-10">
                            {/* Hero Image */}
                            <div className="aspect-video w-full rounded-2xl overflow-hidden shadow-lg bg-gray-200 group">
                                <img
                                    src={projet.image}
                                    alt={projet.titre}
                                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                />
                            </div>

                            {/* Description */}
                            <section className="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                                <h2 className="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                                    <div className="p-2 bg-brand-secondary/10 rounded-lg text-brand-secondary">
                                        <Lightbulb className="w-6 h-6" />
                                    </div>
                                    À propos du projet
                                </h2>
                                <div className="prose prose-lg text-gray-600 max-w-none leading-relaxed" dangerouslySetInnerHTML={{ __html: projet.description }} />
                            </section>

                            {/* Problematique & Solution Grid */}
                            <div className="grid md:grid-cols-2 gap-6">
                                <section className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 h-full">
                                    <h2 className="text-lg font-bold text-gray-900 mb-4 flex items-center gap-3">
                                        <div className="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center">
                                            <Target className="w-4 h-4 text-red-500" />
                                        </div>
                                        Problématique
                                    </h2>
                                    <div className="text-gray-600 leading-relaxed text-sm" dangerouslySetInnerHTML={{ __html: projet.problematique }} />
                                </section>

                                <section className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 h-full">
                                    <h2 className="text-lg font-bold text-gray-900 mb-4 flex items-center gap-3">
                                        <div className="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center">
                                            <CheckCircle2 className="w-4 h-4 text-green-600" />
                                        </div>
                                        Proposition de valeur
                                    </h2>
                                    <div className="text-gray-600 leading-relaxed text-sm" dangerouslySetInnerHTML={{ __html: projet.proposition_valeur }} />
                                </section>
                            </div>

                            {/* Segments & Pitch */}
                            <section className="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                                <div className="space-y-10">
                                    <div>
                                        <h2 className="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                                            <div className="p-2 bg-brand-secondary/10 rounded-lg text-brand-secondary">
                                                <Users className="w-5 h-5" />
                                            </div>
                                            Segments Clients
                                        </h2>
                                        <div className="text-gray-600 leading-relaxed pl-12" dangerouslySetInnerHTML={{ __html: projet.segments_clients }} />
                                    </div>

                                    <div className="border-t border-gray-100 pt-8">
                                        <h2 className="text-xl font-bold text-gray-900 mb-4 flex items-center gap-3">
                                            <div className="p-2 bg-brand-secondary/10 rounded-lg text-brand-secondary">
                                                <Rocket className="w-5 h-5" />
                                            </div>
                                            Le Pitch
                                        </h2>
                                        <div className="ml-12 p-6 bg-gray-50 rounded-xl border border-gray-100 italic text-gray-700 leading-relaxed relative">
                                            <span className="absolute top-4 left-4 text-4xl text-gray-300 font-serif">"</span>
                                            <div className="relative z-10" dangerouslySetInnerHTML={{ __html: projet.pitch_projet }} />
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>

                        {/* Sidebar - Right Column */}
                        <div className="space-y-6">
                            {/* Entrepreneur Card */}
                            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:sticky lg:top-24">
                                <h3 className="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6">Informations entrepreneur</h3>

                                <div className="flex items-center gap-4 mb-6">
                                    <div className="w-14 h-14 rounded-full bg-brand-secondary text-white flex items-center justify-center text-xl font-bold shadow-md">
                                        {projet.entrepreneur.nom.charAt(0)}
                                    </div>
                                    <div>
                                        <div className="font-bold text-gray-900">{projet.entrepreneur.nom}</div>
                                        <div className="text-brand-secondary text-sm font-medium">{projet.entrepreneur.profession}</div>
                                    </div>
                                </div>

                                <div className="space-y-4">
                                    {projet.entrepreneur.email && (
                                        <div className="flex items-center gap-3 text-gray-600 text-sm group">
                                            <div className="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-brand-secondary/10 group-hover:text-brand-secondary transition-colors">
                                                <Mail className="w-4 h-4" />
                                            </div>
                                            <span className="truncate">{projet.entrepreneur.email}</span>
                                        </div>
                                    )}

                                    <div className="flex items-center gap-3 text-gray-600 text-sm group">
                                        <div className="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-brand-secondary/10 group-hover:text-brand-secondary transition-colors">
                                            <Calendar className="w-4 h-4" />
                                        </div>
                                        <span>Membre depuis {projet.created_at ? new Date(projet.created_at).getFullYear() : '2024'}</span>
                                    </div>
                                </div>

                                <hr className="my-6 border-gray-100" />

                                <div>
                                    <h4 className="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Structure d'accompagnement</h4>
                                    {projet.entrepreneur.sae ? (
                                        <Link href={`/sae/${projet.entrepreneur.sae.id}`} className="group block bg-gray-50 hover:bg-brand-secondary/5 rounded-xl p-4 transition-all border border-gray-100 hover:border-brand-secondary/20">
                                            <div className="font-bold text-gray-900 group-hover:text-brand-secondary transition-colors mb-1">
                                                {projet.entrepreneur.sae.nom}
                                            </div>
                                            <div className="text-xs text-gray-500 flex items-center gap-1.5">
                                                <Briefcase className="w-3 h-3" />
                                                {projet.entrepreneur.sae.universite}
                                            </div>
                                        </Link>
                                    ) : (
                                        <div className="text-sm text-gray-400 italic bg-gray-50 p-3 rounded-lg text-center">Aucune SAE partenaire</div>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <Footer />
        </div>
    );
}