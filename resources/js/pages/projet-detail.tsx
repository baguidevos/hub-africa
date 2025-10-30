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
            {/* Hero image + Info */}
            <section className="pb-0 px-0 bg-white">
                <div className="w-full h-64 lg:h-[360px] bg-gray-100" style={{overflow:'hidden'}}>
                    <img src={projet.image} alt={projet.titre} className="w-full h-full object-cover object-center" style={{borderRadius:0}} />
                </div>
                <div className="max-w-7xl mx-auto flex flex-col lg:flex-row gap-0 border-b border-gray-200" style={{borderRadius:0}}>
                    {/* Main info */}
                    <div className="flex-1 px-8 pt-10 pb-10 bg-white" style={{borderRadius:0}}>
                        <div className="inline-block mb-2 px-0 py-0">
                            <span className="font-mono text-xs uppercase tracking-widest text-gray-600 font-semibold">{projet.domaine}</span>
                        </div>
                        <div className="text-4xl lg:text-5xl font-bold text-gray-900 mb-8" style={{borderRadius:0}} dangerouslySetInnerHTML={{__html: projet.titre}}/>
                        <div className="flex gap-4 mb-5">
                            <div className="px-4 py-1 bg-gray-100 border border-gray-300 text-base text-gray-900 font-semibold" style={{borderRadius:0}}>{projet.etape}</div>
                            <div className="px-4 py-1 bg-gray-100 border border-gray-300 text-base text-gray-900 font-semibold" style={{borderRadius:0}}>{projet.progress}%</div>
                            <div className="px-4 py-1 bg-gray-100 border border-gray-300 text-base text-gray-900 font-semibold" style={{borderRadius:0}}>{projet.created_at ? new Date(projet.created_at).getFullYear() : '2024'}</div>
                        </div>
                        <div className="text-gray-600 font-medium mb-3">{projet.entrepreneur.nom} <span className="text-xs font-mono text-gray-400 pl-3">{projet.entrepreneur.profession}</span></div>
                    </div>
                    {/* Sidebar sticky */}
                    <aside className="w-full lg:max-w-xs border-l border-gray-200 bg-gray-50 flex-shrink-0 px-8 py-10 lg:sticky lg:top-20" style={{borderRadius:0}}>
                        <div className="mb-8">
                            <div className="text-xs font-mono uppercase mb-2 text-gray-500">Créateur</div>
                            <div className="font-semibold text-gray-900 mb-0">{projet.entrepreneur.nom}</div>
                            <div className="text-sm text-gray-500 mb-0">{projet.entrepreneur.profession}</div>
                            {projet.entrepreneur.email && <div className="text-xs text-gray-500 mt-1">{projet.entrepreneur.email}</div>}
                        </div>
                        <hr className="border-gray-200 my-6" style={{borderRadius:0}} />
                        <div>
                            <div className="text-xs font-mono uppercase mb-2 text-gray-500">SAE partenaire</div>
                            {projet.entrepreneur.sae ? (
                                <a href={`/sae/${projet.entrepreneur.sae.id}`} className="block text-gray-900 font-semibold" style={{textDecoration:'underline', borderRadius:0}}>
                                    {projet.entrepreneur.sae.nom} <span className="text-xs font-mono text-gray-400">({projet.entrepreneur.sae.universite})</span>
                                </a>
                            ) : (
                                <span className="italic text-gray-400">Aucune SAE partenaire</span>
                            )}
                        </div>
                    </aside>
                </div>
            </section>
            {/* Main content */}
            <section className="max-w-7xl mx-auto px-8 py-12 border-b border-gray-200" style={{borderRadius:0}}>
                <div className="grid lg:grid-cols-2 gap-12">
                    <div className="space-y-16">
                        {/* Description */}
                        <div>
                            <div className="flex items-center mb-3 gap-3">
                                <span className="block w-4 h-[2px] bg-gray-600" style={{borderRadius:0}} />
                                <span className="uppercase font-mono text-sm tracking-widest text-gray-700">description</span>
                            </div>
                            <div className="text-gray-900 leading-relaxed text-lg mt-2" dangerouslySetInnerHTML={{ __html: projet.description }} />
                        </div>
                        {/* Problématique */}
                        <div>
                            <div className="flex items-center mb-3 gap-3">
                                <span className="block w-4 h-[2px] bg-gray-600" style={{borderRadius:0}} />
                                <span className="uppercase font-mono text-sm tracking-widest text-gray-700">problématique</span>
                            </div>
                            <div className="text-gray-900 leading-relaxed text-lg mt-2" dangerouslySetInnerHTML={{ __html: projet.problematique }} />
                        </div>
                        {/* Segments Clients */}
                        <div>
                            <div className="flex items-center mb-3 gap-3">
                                <span className="block w-4 h-[2px] bg-gray-600" style={{borderRadius:0}} />
                                <span className="uppercase font-mono text-sm tracking-widest text-gray-700">segments clients</span>
                            </div>
                            <div className="text-gray-900 leading-relaxed text-lg mt-2" dangerouslySetInnerHTML={{ __html: projet.segments_clients }} />
                        </div>
                        {/* Proposition de Valeur */}
                        <div>
                            <div className="flex items-center mb-3 gap-3">
                                <span className="block w-4 h-[2px] bg-gray-600" style={{borderRadius:0}} />
                                <span className="uppercase font-mono text-sm tracking-widest text-gray-700">proposition de valeur</span>
                            </div>
                            <div className="text-gray-900 leading-relaxed text-lg mt-2" dangerouslySetInnerHTML={{ __html: projet.proposition_valeur }} />
                        </div>
                        {/* Pitch Projet */}
                        <div>
                            <div className="flex items-center mb-3 gap-3">
                                <span className="block w-4 h-[2px] bg-gray-600" style={{borderRadius:0}} />
                                <span className="uppercase font-mono text-sm tracking-widest text-gray-700">pitch projet</span>
                            </div>
                            <div className="text-gray-900 leading-relaxed text-lg mt-2" dangerouslySetInnerHTML={{ __html: projet.pitch_projet }} />
                        </div>
                    </div>
                </div>
            </section>
            <Footer />
        </div>
    );
}