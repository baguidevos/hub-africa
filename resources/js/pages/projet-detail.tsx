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
            <div className="min-h-screen bg-white font-jakarta-sans">
                <AppBar />
                <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-4xl mx-auto text-center">
                        <div className="bg-white shadow-sm p-8">
                            <h2 className="text-2xl font-jakarta-bold text-gray-900 mb-4">Projet non trouvé</h2>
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
        <div className="min-h-screen bg-white font-jakarta-sans">
            <AppBar />
            
            {/* Hero Section */}
            <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>
                
                <div className="max-w-7xl mx-auto relative z-10">
                    <div className="flex flex-col lg:flex-row items-start space-y-8 lg:space-y-0 lg:space-x-12">
                        {/* Image en grand */}
                        <div className="w-full lg:w-2/3">
                            <div className="w-full h-96 lg:h-[500px] bg-white shadow-sm overflow-hidden">
                                <img 
                                    src={projet.image} 
                                    alt={projet.titre}
                                    className="w-full h-full object-cover"
                                />
                            </div>
                        </div>
                        
                        {/* Informations principales */}
                        <div className="w-full lg:w-1/3 space-y-6">
                            {/* Badge domaine */}
                            <div className="inline-flex items-center px-4 py-2 bg-lime-400/10 shadow-sm text-lime-600 text-sm font-medium">
                                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                </svg>
                                {projet.domaine}
                            </div>
                            
                            {/* Titre */}
                            <h1 className="text-3xl lg:text-4xl font-jakarta-bold text-gray-900 leading-tight">
                                {projet.titre}
                            </h1>
                            
                            {/* Informations créateur */}
                            <div className="space-y-2">
                                <p className="text-lg text-gray-600 font-medium">{projet.entrepreneur.nom}</p>
                                <p className="text-gray-500">{projet.entrepreneur.profession}</p>
                            </div>
                            
                            {/* Stats modernes */}
                            <div className="grid grid-cols-3 gap-4">
                                <div className="text-center lg:text-left">
                                    <div className="text-2xl font-jakarta-bold text-lime-600 mb-1">{projet.progress}%</div>
                                    <div className="text-xs text-gray-500 font-medium">Progression</div>
                                </div>
                                <div className="text-center lg:text-left">
                                    <div className="text-2xl font-jakarta-bold text-gray-900 mb-1">{projet.etape}</div>
                                    <div className="text-xs text-gray-500 font-medium">Étape</div>
                                </div>
                                <div className="text-center lg:text-left">
                                    <div className="text-2xl font-jakarta-bold text-gray-900 mb-1">
                                        {projet.created_at ? new Date(projet.created_at).getFullYear() : '2024'}
                                    </div>
                                    <div className="text-xs text-gray-500 font-medium">Année</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Contenu principal */}
            <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
                <div className="max-w-7xl mx-auto relative z-10">
                    <div className="grid lg:grid-cols-3 gap-8">
                        {/* Sidebar */}
                        <div className="lg:col-span-1 space-y-6">
                            {/* Créateur */}
                            <div className="bg-white shadow-sm p-6 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-4">
                                    <div className="w-8 h-8 bg-lime-400/10 flex items-center justify-center mr-3">
                                        <svg className="w-4 h-4 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h3 className="text-lg font-jakarta-semibold text-gray-900">Créateur</h3>
                                </div>
                                <div className="space-y-2">
                                    <p className="text-gray-600 font-medium">{projet.entrepreneur.nom}</p>
                                    <p className="text-sm text-gray-500">{projet.entrepreneur.profession}</p>
                                    {projet.entrepreneur.email && (
                                    <p className="text-sm text-gray-500">{projet.entrepreneur.email}</p>
                                    )}
                                </div>
                            </div>

                            {/* SAE Partenaire */}
                            <div className="bg-white shadow-sm p-6 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-4">
                                    <div className="w-8 h-8 bg-lime-400/10 flex items-center justify-center mr-3">
                                        <svg className="w-4 h-4 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-6a1 1 0 00-1-1H9a1 1 0 00-1 1v6a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h3 className="text-lg font-jakarta-semibold text-gray-900">SAE Partenaire</h3>
                                </div>
                                {projet.entrepreneur.sae ? (
                                    <Link 
                                        href={`/sae/${projet.entrepreneur.sae.id}`}
                                        className="block text-lime-600 hover:text-lime-700 font-medium transition-colors"
                                    >
                                        {projet.entrepreneur.sae.nom} ({projet.entrepreneur.sae.universite})
                                    </Link>
                                ) : (
                                    <p className="text-gray-500 italic">Aucune SAE partenaire</p>
                                )}
                            </div>
                        </div>

                        {/* Contenu principal */}
                        <div className="lg:col-span-2 space-y-8">
                            {/* Description */}
                            <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-6">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h2 className="text-2xl font-jakarta-bold text-gray-900">Description</h2>
                                </div>
                                <div 
                                    className="text-gray-600 leading-relaxed text-lg"
                                    dangerouslySetInnerHTML={{ __html: projet.description }}
                                />
                            </div>

                            {/* Problématique */}
                            <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-6">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-6a1 1 0 00-1 1v3H7a1 1 0 000 2h1v1a1 1 0 002 0v-1h1a1 1 0 100-2h-1V5a1 1 0 00-1-1z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h2 className="text-2xl font-jakarta-bold text-gray-900">Problématique</h2>
                                </div>
                                <div 
                                    className="text-gray-600 leading-relaxed text-lg"
                                    dangerouslySetInnerHTML={{ __html: projet.problematique }}
                                />
                            </div>

                            {/* Segments Clients */}
                            <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-6">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h2 className="text-2xl font-jakarta-bold text-gray-900">Segments Clients</h2>
                                </div>
                                <div 
                                    className="text-gray-600 leading-relaxed text-lg"
                                    dangerouslySetInnerHTML={{ __html: projet.segments_clients }}
                                />
                            </div>

                            {/* Proposition de Valeur */}
                            <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-6">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h2 className="text-2xl font-jakarta-bold text-gray-900">Proposition de Valeur</h2>
                                </div>
                                <div 
                                    className="text-gray-600 leading-relaxed text-lg"
                                    dangerouslySetInnerHTML={{ __html: projet.proposition_valeur }}
                                />
                            </div>

                            {/* Pitch Projet */}
                            <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-6">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M9.383 2.007a1 1 0 01.217.198l.001.001 2.498 2.498a1 1 0 01-.707 1.707H10V8a1 1 0 11-2 0V6.5H5.498a1 1 0 01-.707-1.707l2.498-2.498a1 1 0 01.217-.198zM16 10a1 1 0 01-1 1h-1.5V14a1 1 0 11-2 0v-3h-3a1 1 0 110-2h3V5.5a1 1 0 012 0V9h1.5a1 1 0 011 1z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h2 className="text-2xl font-jakarta-bold text-gray-900">Pitch Projet</h2>
                                </div>
                                <div 
                                    className="text-gray-600 leading-relaxed text-lg"
                                    dangerouslySetInnerHTML={{ __html: projet.pitch_projet }}
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <Footer />
        </div>
    );
}