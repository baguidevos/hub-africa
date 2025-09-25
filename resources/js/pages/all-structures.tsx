import { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import SimpleAnimate from '../components/SimpleAnimate';

interface SaeData {
    id: number;
    title: string;
    university: string;
    logo: string;
    description: string;
    vision?: string;
    mission?: string;
    services?: string;
    tags: string[];
}

export default function AllStructures() {
    const [structures, setStructures] = useState<SaeData[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [activeFilter, setActiveFilter] = useState('Toutes');

    useEffect(() => {
        const fetchSaes = async () => {
            try {
                console.log('Fetching SAEs...');
                const response = await fetch('/api/saes');
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('SAEs data received:', data);
                setStructures(data);
            } catch (err) {
                console.error('Error fetching SAEs:', err);
                setError(err instanceof Error ? err.message : 'Une erreur est survenue');
                // Fallback data en cas d'erreur
                setStructures([
                    {
                        id: 1,
                        title: "CAVRIS",
                        university: "Université de Lomé",
                        logo: "https://via.placeholder.com/150x150?text=CA",
                        description: "Un espace d'innovation dédié à la recherche, à l'accompagnement des projets et au développement entrepreneurial.",
                        tags: ["Couveuse", "Fablab", "Espace coworking"],
                    },
                    {
                        id: 2,
                        title: "ISLA",
                        university: "Institut Supérieur de Lomé",
                        logo: "https://via.placeholder.com/150x150?text=IS",
                        description: "Une école de référence qui forme les leaders de demain et accompagne les étudiants dans leurs projets entrepreneuriaux.",
                        tags: ["Couveuse", "Fablab", "Espace coworking"],
                    },
                    {
                        id: 3,
                        title: "ISMB",
                        university: "Institut Supérieur de Management",
                        logo: "https://via.placeholder.com/150x150?text=IM",
                        description: "Un institut spécialisé dans la formation en management et l'accompagnement entrepreneurial.",
                        tags: ["Incubateur", "Formation", "Mentorat"],
                    },
                    {
                        id: 4,
                        title: "CRET",
                        university: "Centre de Recherche",
                        logo: "https://via.placeholder.com/150x150?text=CR",
                        description: "Centre de recherche et d'innovation technologique pour l'entrepreneuriat.",
                        tags: ["Recherche", "Innovation", "Technologie"],
                    },
                    {
                        id: 5,
                        title: "FABLAB Togo",
                        university: "Réseau National",
                        logo: "https://via.placeholder.com/150x150?text=FL",
                        description: "Réseau de fablabs pour la fabrication numérique et l'innovation ouverte.",
                        tags: ["Fablab", "Prototypage", "Innovation"],
                    },
                    {
                        id: 6,
                        title: "COWORKING+",
                        university: "Espace Collaboratif",
                        logo: "https://via.placeholder.com/150x150?text=CW",
                        description: "Espace de coworking moderne pour entrepreneurs et startups.",
                        tags: ["Coworking", "Networking", "Accompagnement"],
                    },
                    {
                        id: 7,
                        title: "STARTUP HUB",
                        university: "Hub Entrepreneurial",
                        logo: "https://via.placeholder.com/150x150?text=SH",
                        description: "Hub dédié aux startups et à l'écosystème entrepreneurial.",
                        tags: ["Startup", "Accélération", "Financement"],
                    },
                    {
                        id: 8,
                        title: "INNOVATION LAB",
                        university: "Laboratoire d'Innovation",
                        logo: "https://via.placeholder.com/150x150?text=IL",
                        description: "Laboratoire d'innovation et de recherche appliquée.",
                        tags: ["Innovation", "R&D", "Prototypage"],
                    }
                ]);
            } finally {
                setLoading(false);
            }
        };

        fetchSaes();
    }, []);

    const categories = ['Toutes', 'Couveuse', 'Fablab', 'Incubateur', 'Coworking', 'Recherche', 'Innovation'];

    const filteredStructures = activeFilter === 'Toutes' 
        ? structures 
        : structures.filter(structure => structure.tags.includes(activeFilter));

    if (loading) {
        return (
            <div className="min-h-screen bg-white font-jakarta-sans">
                <Head title="Toutes les structures d'accompagnement" />
                <AppBar showBackButton={true} backHref="/" backText="Retour à l'accueil" />
                
                <main className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-7xl mx-auto relative z-10">
                        <div className="text-center mb-16">
                            <div className="h-8 bg-gray-300 mb-4 mx-auto w-96 animate-pulse"></div>
                            <div className="h-4 bg-gray-300 mb-12 mx-auto w-64 animate-pulse"></div>
                        </div>
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {[...Array(8)].map((_, i) => (
                                <div key={i} className="bg-white shadow-sm overflow-hidden">
                                    <div className="h-32 bg-gray-300 animate-pulse"></div>
                                    <div className="p-8">
                                        <div className="h-6 bg-gray-300 mb-3 animate-pulse"></div>
                                        <div className="h-4 bg-gray-300 mb-6 animate-pulse"></div>
                                        <div className="flex gap-2 mb-6">
                                            <div className="h-6 bg-gray-300 w-20 animate-pulse"></div>
                                            <div className="h-6 bg-gray-300 w-16 animate-pulse"></div>
                                        </div>
                                        <div className="h-8 bg-gray-300 w-24 animate-pulse"></div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </main>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-white font-jakarta-sans">
            <Head title="Toutes les structures d'accompagnement" />
            <AppBar showBackButton={true} backHref="/" backText="Retour à l'accueil" />
            
            <main className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>
                
                <div className="max-w-7xl mx-auto relative z-10">
                    {/* Section header */}
                    <div className="text-center mb-16">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                            Structures d'accompagnement
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-jakarta-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                            Toutes nos <span className="text-lime-600">structures partenaires</span>
                        </h1>
                        <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                            Découvrez l'ensemble des incubateurs, fablabs et couveuses qui soutiennent l'entrepreneuriat étudiant au Togo.
                        </p>
                    </div>

                    {/* Filter tabs */}
                    <div className="flex flex-wrap justify-center gap-2 mb-16">
                        {categories.map((category) => (
                            <button 
                                key={category}
                                onClick={() => setActiveFilter(category)}
                                className={`px-6 py-2.5 text-sm font-medium border-2 transition-all ${
                                    activeFilter === category
                                        ? 'bg-lime-400 text-white border-lime-400'
                                        : 'bg-white text-gray-600 border-gray-300 hover:shadow-lg hover:text-white hover:bg-lime-400'
                                }`}
                            >
                                {category}
                            </button>
                        ))}
                    </div>

                    {/* Structures grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {filteredStructures.map((structure, index) => (
                            <SimpleAnimate key={structure.id}>
                                <div className="group bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                    <div className="p-6">
                                        {/* Logo et informations principales */}
                                        <div className="flex items-start space-x-4 mb-6">
                                            <div className="relative">
                                                <img 
                                                    src={structure.logo} 
                                                    alt={`${structure.title} logo`} 
                                                    className="w-16 h-16 object-cover border-2 border-gray-200 group-hover:shadow-lg transition-colors"
                                                />
                                                <div className="absolute -top-1 -right-1 w-6 h-6 bg-lime-600 flex items-center justify-center">
                                                    <svg className="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                                                    </svg>
                                                </div>
                                            </div>
                                            
                                            <div className="flex-1 min-w-0">
                                                <h3 className="text-lg font-jakarta-bold text-gray-900 mb-1 group-hover:text-lime-600 transition-colors">
                                                    {structure.title}
                                                </h3>
                                                <div className="flex items-center text-xs text-gray-500 mb-2">
                                                    <svg className="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                                    </svg>
                                                    {structure.university}
                                                </div>
                                            </div>
                                        </div>
                                        
                                        {/* Description */}
                                        <p className="text-sm text-gray-600 leading-relaxed mb-6 line-clamp-3">
                                            {structure.description}
                                        </p>
                                        
                                        {/* Tags modernes */}
                                        <div className="flex flex-wrap gap-2 mb-6">
                                            {structure.tags.map((tag, tagIndex) => (
                                                <span key={tagIndex} className="inline-flex items-center px-3 py-1 text-xs font-medium text-lime-600 bg-lime-400/10 border border-lime-400 hover:bg-lime-400/20 transition-colors">
                                                    <div className="w-2 h-2 bg-lime-600 mr-2"></div>
                                                    {tag}
                                                </span>
                                            ))}
                                        </div>
                                        
                                        {/* Bouton moderne */}
                                        <a 
                                            href={`/sae/${structure.id}`}
                                            className="group/btn w-full inline-flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg text-gray-700 hover:text-white text-sm font-medium transition-all duration-200"
                                        >
                                            <span>Découvrir la structure</span>
                                            <svg className="w-4 h-4 ml-2 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </a>
                                    </div>
                                    
                                </div>
                            </SimpleAnimate>
                        ))}
                    </div>

                    {/* Results count */}
                    <div className="mt-16 text-center">
                        <p className="text-gray-600">
                            {filteredStructures.length} structure{filteredStructures.length > 1 ? 's' : ''} 
                            {activeFilter !== 'Toutes' && ` dans la catégorie "${activeFilter}"`}
                        </p>
                    </div>
                </div>
            </main>
            <Footer />
        </div>
    );
}
