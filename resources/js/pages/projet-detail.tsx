import { Link } from '@inertiajs/react';
import AppBar from '@/components/AppBar';
import Footer from '@/components/Footer';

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
    console.log('ProjetDetailPage rendered with projet:', projet);
    
    if (!projet) {
        return (
            <div className="min-h-screen bg-white font-poppins">
                <AppBar />
                <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-4xl mx-auto text-center">
                        <div className="bg-white shadow-sm p-8">
                            <h2 className="text-2xl font-poppins-bold text-gray-900 mb-4">Projet non trouvé</h2>
                            <p className="text-gray-600 mb-6">Le projet que vous recherchez n'existe pas ou a été supprimé.</p>
                            <Link 
                                href="/" 
                                className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg text-gray-700 hover:text-white transition-all duration-200"
                            >
                        Retour à l'accueil
                    </Link>
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-white font-poppins">
            <AppBar />
            
            {/* Hero Section */}
            <section className="py-24 px-6 lg:px-16 relative bg-white">
                <div className="max-w-7xl mx-auto">
                    <div className="flex flex-col lg:flex-row items-start gap-12">
                        {/* Image en grand */}
                        <div className="w-full lg:w-2/3">
                            <div className="relative w-full h-96 lg:h-[540px] overflow-hidden">
                                <img 
                                    src={projet.image} 
                                    alt={projet.titre}
                                    className="w-full h-full object-cover"
                                />
                                {/* Domaine chip on image */}
                                <div className="absolute top-4 left-4 inline-flex items-center px-3 py-1 text-xs font-medium bg-white/80 backdrop-blur text-gray-900">
                                    <span className="w-1.5 h-1.5 rounded-full bg-lime-500 mr-2"></span>
                                    {projet.domaine}
                                </div>
                            </div>
                        </div>
                        
                        {/* Informations principales */}
                        <div className="w-full lg:w-1/3 lg:sticky lg:top-24">
                            {/* Titre */}
                            <div className="text-3xl lg:text-5xl font-bold text-gray-900 leading-tight tracking-tight" dangerouslySetInnerHTML={{ __html: projet.titre }} />
                            
                            {/* Chips */}
                            <div className="mt-4 flex flex-wrap gap-2">
                                <span className="px-3 py-1 text-xs uppercase tracking-wide bg-gray-50 text-gray-700">{projet.etape}</span>
                                {projet.created_at && (
                                    <span className="px-3 py-1 text-xs uppercase tracking-wide bg-gray-50 text-gray-700">{new Date(projet.created_at).toLocaleDateString('fr-FR')}</span>
                                )}
                            </div>

                            {/* Informations créateur */}
                            <div className="mt-6">
                                <p className="text-base text-gray-700 font-medium">{projet.entrepreneur.nom}</p>
                                <p className="text-gray-500">{projet.entrepreneur.profession}</p>
                            </div>
                            
                            {/* CTAs */}
                            <div className="mt-8 flex flex-wrap gap-3">
                                {projet.entrepreneur.email && (
                                    <a href={`mailto:${projet.entrepreneur.email}`} className="inline-flex items-center px-5 py-2 bg-gray-900 text-white hover:bg-gray-800 transition">
                                        Contacter l'entrepreneur
                                    </a>
                                )}
                                {projet.entrepreneur.sae && (
                                    <Link href={`/sae/${projet.entrepreneur.sae.id}`} className="inline-flex items-center px-5 py-2 bg-white text-gray-900 hover:text-lime-600 transition">
                                        Voir la SAE
                                    </Link>
                                )}
                            </div>

                            {/* Stats */}
                            <div className="mt-10 grid grid-cols-3 gap-6">
                                <div>
                                    <div className="text-2xl lg:text-3xl font-bold text-lime-600">{projet.progress}%</div>
                                    <div className="text-xs text-gray-500 mt-1">Progression</div>
                                </div>
                                <div>
                                    <div className="text-2xl lg:text-3xl font-bold text-gray-900">{projet.etape}</div>
                                    <div className="text-xs text-gray-500 mt-1">Étape</div>
                                </div>
                                <div>
                                    <div className="text-2xl lg:text-3xl font-bold text-gray-900">
                                        {projet.created_at ? new Date(projet.created_at).getFullYear() : '2024'}
                                    </div>
                                    <div className="text-xs text-gray-500 mt-1">Année</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Contenu principal */}
            <section className="py-20 px-6 lg:px-16 bg-white">
                <div className="max-w-5xl mx-auto">
                    <div className="grid lg:grid-cols-3 gap-16">
                        {/* Sidebar */}
                        <div className="lg:col-span-1 space-y-10">
                            {/* Créateur */}
                            <div>
                                <h3 className="text-base font-semibold text-gray-900">Créateur</h3>
                                <div className="space-y-1">
                                    <p className="text-gray-700 font-medium">{projet.entrepreneur.nom}</p>
                                    <p className="text-sm text-gray-500">{projet.entrepreneur.profession}</p>
                                    {projet.entrepreneur.email && (
                                        <p className="text-sm text-gray-500">{projet.entrepreneur.email}</p>
                                    )}
                                </div>
                            </div>

                            {/* Divider */}
                            <div className="h-px bg-gray-100"></div>

                            {/* SAE Partenaire */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">SAE Partenaire</div>
                                {projet.entrepreneur.sae ? (
                                    <Link 
                                        href={`/sae/${projet.entrepreneur.sae.id}`}
                                        className="block text-gray-900 hover:text-lime-600 font-medium"
                                    >
                                        {projet.entrepreneur.sae.nom} ({projet.entrepreneur.sae.universite})
                                    </Link>
                                ) : (
                                    <p className="text-gray-500 italic">Aucune SAE partenaire</p>
                                )}
                            </div>
                        </div>

                        {/* Contenu principal */}
                        <div className="lg:col-span-2 space-y-16">
                            {/* Description */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">Description</div>
                                <div className="text-gray-800 leading-relaxed text-[17px]" dangerouslySetInnerHTML={{ __html: projet.description }} />
                            </div>

                            {/* Divider */}
                            <div className="h-px bg-gray-100"></div>

                            {/* Problématique */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">Problématique</div>
                                <div className="text-gray-800 leading-relaxed text-[17px]" dangerouslySetInnerHTML={{ __html: projet.problematique }} />
                            </div>

                            <div className="h-px bg-gray-100"></div>

                            {/* Segments Clients */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">Segments Clients</div>
                                <div className="text-gray-800 leading-relaxed text-[17px]" dangerouslySetInnerHTML={{ __html: projet.segments_clients }} />
                            </div>

                            <div className="h-px bg-gray-100"></div>

                            {/* Proposition de Valeur */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">Proposition de Valeur</div>
                                <div className="text-gray-800 leading-relaxed text-[17px]" dangerouslySetInnerHTML={{ __html: projet.proposition_valeur }} />
                            </div>

                            <div className="h-px bg-gray-100"></div>

                            {/* Pitch Projet */}
                            <div>
                                <div className="mb-3 text-xs uppercase tracking-wider text-gray-500">Pitch Projet</div>
                                <div className="text-gray-800 leading-relaxed text-[17px]" dangerouslySetInnerHTML={{ __html: projet.pitch_projet }} />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <Footer />
        </div>
    );
}