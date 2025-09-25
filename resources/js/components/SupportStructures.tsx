import { useState, useEffect } from 'react';
import SimpleAnimate from './SimpleAnimate';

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

export default function SupportStructures() {
    const [structures, setStructures] = useState<SaeData[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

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
                    }
                ]);
            } finally {
                setLoading(false);
            }
        };

        fetchSaes();
    }, []);

    console.log('SupportStructures render - loading:', loading, 'error:', error, 'structures count:', structures.length);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>
                
                <div className="max-w-7xl mx-auto relative z-10">
                    <div className="text-center mb-16">
                        <div className="h-8 bg-gray-300 mb-4 mx-auto w-96 animate-pulse"></div>
                        <div className="h-4 bg-gray-300 mb-12 mx-auto w-64 animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {[...Array(6)].map((_, i) => (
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
            </section>
        );
    }

    if (error) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
                <div className="max-w-7xl mx-auto relative z-10 text-center">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                        Structures d'accompagnement
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                        Découvrez nos <span className="text-lime-600">structures partenaires</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                        Découvrez les incubateurs, fablabs et couveuses qui soutiennent l'entrepreneuriat étudiant.
                    </p>
                    <div className="text-red-600">
                        <p>Erreur lors du chargement des données: {error}</p>
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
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
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                        Découvrez nos <span className="text-lime-600">structures partenaires</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Découvrez les incubateurs, fablabs et couveuses qui soutiennent l'entrepreneuriat étudiant.
                    </p>
                </div>

                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    {structures.slice(0, 6).map((structure, index) => (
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
                                            <h3 className="text-lg font-poppins-bold text-gray-900 mb-1 group-hover:text-lime-600 transition-colors">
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
                                        className="group/btn w-full inline-flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg text-gray-700 hover:text-black text-sm font-medium transition-all duration-200"
                                    >
                                        <span>Découvrir SAE</span>
                                        <svg className="w-4 h-4 ml-2 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </div>
                                
                            </div>
                        </SimpleAnimate>
                    ))}
                </div>
                
                {/* Bottom CTA */}
                <div className="mt-20 text-center">
                    <a 
                        href="/all-structures"
                        className="group inline-flex items-center px-8 py-4 bg-white shadow-sm text-gray-700 font-semibold hover:shadow-lg hover:text-black hover:bg-lime-400 transition-all duration-200 transform hover:-translate-y-0.5"
                    >
                        <span>Voir tous les SAEs</span>
                        <svg className="w-5 h-5 ml-3 text-gray-400 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    );
}