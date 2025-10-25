
import React, { useState, useEffect } from 'react';

interface Outil {
    id: number;
    title: string;
    description: string;
    image: string;
    type: string;
    sae: string;
    created_at: string | null;
    uuid?: string;
    is_active?: boolean;
    closes_at?: string;
    date_debut?: string;
    date_fin?: string;
    debut_inscription?: string;
    fin_inscription?: string;
}

export default function ToolsSection() {
    const [outils, setOutils] = useState<Outil[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [showAll, setShowAll] = useState(false);

    // Outils par défaut en cas d'erreur ou de données vides
    const defaultTools = [
        {
            id: 1,
            title: "Guide pratique",
            description: "Accédez à des supports détaillés pour structurer vos projets entrepreneuriaux.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.206 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.794 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.794 5 16.5 5c1.706 0 3.332.477 4.5 1.253v13C19.832 18.477 18.206 18 16.5 18c-1.706 0-3.332.477-4.5 1.253"></path>
                </svg>
            ),
            resources: "12 guides",
        },
        {
            id: 2,
            title: "Tutos vidéo",
            description: "Apprenez pas à pas avec des experts reconnus dans leur domaine.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            ),
            resources: "24 vidéos",
        },
        {
            id: 3,
            title: "Outils interactifs",
            description: "Testez vos idées avec nos simulateurs et modèles personnalisables.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            ),
            resources: "8 outils",
        },
        {
            id: 4,
            title: "Modèles financiers",
            description: "Créez des prévisions financières solides pour votre projet.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            ),
            resources: "5 templates",
        },
    ];

    useEffect(() => {
        const fetchOutils = async () => {
            try {
                const response = await fetch('http://localhost:8000/api/outils');
                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des outils');
                }
                const data = await response.json();
                setOutils(data);
            } catch (err) {
                console.error('Erreur API outils:', err);
                setError('Erreur lors du chargement des outils');
                // Ne pas utiliser les outils par défaut, laisser le tableau vide
                setOutils([]);
            } finally {
                setLoading(false);
            }
        };

        fetchOutils();
    }, []);

    // Fonction pour obtenir l'icône selon le type d'outil
    const getIconForType = (type: string) => {
        switch (type) {
            case 'Formulaire':
                return (
                    <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                );
            case 'Programme d\'accompagnement':
                return (
                    <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.206 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.794 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.794 5 16.5 5c1.706 0 3.332.477 4.5 1.253v13C19.832 18.477 18.206 18 16.5 18c-1.706 0-3.332.477-4.5 1.253"></path>
                    </svg>
                );
            default:
                return (
                    <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                );
        }
    };

    // Utiliser seulement les outils de l'API (pas d'outils par défaut)
    const toolsToDisplay = outils;

    // Déterminer quels outils afficher selon l'état showAll
    const displayedTools = showAll ? toolsToDisplay : toolsToDisplay.slice(0, 4);
    const hasMoreTools = toolsToDisplay.length > 4;

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative" style={{ backgroundColor: '#F8B81D' }}>
                <div className="max-w-7xl mx-auto relative z-10">
                    <div className="text-center mb-16">
                        <div className="h-8 bg-gray-300 rounded mb-4 mx-auto w-96 animate-pulse"></div>
                        <div className="h-4 bg-gray-300 rounded mb-12 mx-auto w-64 animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                        {[...Array(4)].map((_, i) => (
                            <div key={i} className="bg-white shadow-sm overflow-hidden">
                                <div className="p-6">
                                    <div className="w-16 h-16 bg-gray-300 rounded mb-6 animate-pulse"></div>
                                    <div className="h-6 bg-gray-300 rounded mb-3 animate-pulse"></div>
                                    <div className="h-4 bg-gray-300 rounded mb-6 animate-pulse"></div>
                                    <div className="flex items-center justify-between">
                                        <div className="h-4 bg-gray-300 rounded w-16 animate-pulse"></div>
                                        <div className="h-4 bg-gray-300 rounded w-20 animate-pulse"></div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 relative" style={{ backgroundColor: '#F8B81D' }}>
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-16">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                        Ressources exclusives
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Accédez à nos <span className="text-white">outils innovants</span>
                    </h2>
                    <p className="text-xl text-white max-w-3xl mx-auto">
                        Explorez notre collection d'outils spécialement conçus pour vous aider à développer, 
                        valider et faire croître votre projet entrepreneurial.
                    </p>
                </div>

                {/* Tools grid */}
                {toolsToDisplay.length === 0 ? (
                    <div className="text-center py-16">
                        <div className="w-24 h-24 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg className="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 className="text-2xl font-poppins-bold text-gray-900 mb-4">Aucun outil disponible</h3>
                        <p className="text-gray-600 max-w-md mx-auto">
                            Les outils seront bientôt disponibles. Revenez plus tard pour découvrir nos ressources.
                        </p>
                    </div>
                ) : (
                    <>
                        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                            {displayedTools.map((tool, index) => (
                                <div key={tool.id} className="group bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                    {/* Tool content */}
                                    <div className="p-6">
                                        {/* Icon with background */}
                                        <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                            {getIconForType(tool.type)}
                                        </div>
                                        
                                        <h3 className="text-lg font-poppins-bold text-gray-900 mb-3 group-hover:text-lime-600 transition-colors">{tool.title}</h3>
                                        <p className="text-sm text-gray-600 mb-6 line-clamp-3 leading-relaxed">{tool.description}</p>
                                        
                                        {/* Tool info */}
                                        <div className="mb-4">
                                            <div className="flex items-center text-xs text-gray-500 mb-1">
                                                <svg className="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clipRule="evenodd" />
                                                </svg>
                                                <span>{tool.type}</span>
                                            </div>
                                            <div className="flex items-center text-xs text-gray-500">
                                                <svg className="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                                </svg>
                                                <span>{tool.sae}</span>
                                            </div>
                                        </div>
                                        
                                        {/* Resources count and action button */}
                                        <div className="flex items-center justify-between">
                                            <span className="text-xs text-gray-500">
                                                {tool.created_at ? `Créé le ${tool.created_at}` : 'Disponible'}
                                            </span>
                                            <a 
                                                href="#" 
                                                className="flex items-center text-sm font-medium text-gray-700 hover:text-lime-600 transition-colors group-hover:text-lime-600"
                                            >
                                                Explorer
                                                <svg className="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>

                        {/* Bouton Voir plus */}
                        {hasMoreTools && (
                            <div className="text-center mt-12">
                                <button
                                    onClick={() => setShowAll(!showAll)}
                                    className="inline-flex items-center px-8 py-4 bg-white text-gray-900 font-poppins-bold text-lg shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 hover:bg-lime-50 hover:text-lime-600"
                                >
                                    {showAll ? 'Voir moins' : 'Voir plus'}
                                    <svg className={`w-5 h-5 ml-2 transform transition-transform ${showAll ? 'rotate-180' : ''}`} fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </div>
                        )}
                    </>
                )}
                
            </div>
        </section>
    );
}

