import React, { useState, useEffect } from 'react';
import SimpleAnimate from './SimpleAnimate';

interface Event {
    id: number;
    title: string;
    description: string;
    image: string;
    category: string;
    author: string;
    created_at: string | null;
    slug: string;
}

export default function Events() {
    const [events, setEvents] = useState<Event[]>([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchEvents = async () => {
            try {
                const response = await fetch('/api/events');
                const data = await response.json();
                setEvents(data);
            } catch (error) {
                console.error('Erreur lors du chargement des événements:', error);
                // Fallback vers des événements par défaut si l'API échoue
                setEvents([
                    {
                        id: 1,
                        title: "Workshops",
                        description: "Ateliers pratiques pour développer vos compétences en entrepreneuriat, innovation et gestion de projet. Apprenez auprès d'experts du secteur.",
                        image: "https://www.cci-creuse.com/wp-content/uploads/2020/05/workshop-1140x760.jpeg",
                        category: "Formation",
                        author: "Équipe Koworkers",
                        created_at: new Date().toLocaleDateString('fr-FR'),
                        slug: "workshops"
                    },
                    {
                        id: 2,
                        title: "Hackathons",
                        description: "Concours intensifs où étudiants et entrepreneurs collaborent pour transformer des idées en solutions innovantes en 48h chrono.",
                        image: "https://miro.medium.com/1*bdBpWWIEPhPGEDQNySTiAw.jpeg",
                        category: "Compétition",
                        author: "Équipe Koworkers",
                        created_at: new Date().toLocaleDateString('fr-FR'),
                        slug: "hackathons"
                    },
                    {
                        id: 3,
                        title: "Demo Days",
                        description: "Journées de présentation où les porteurs de projets exposent leurs innovations devant investisseurs, mentors et partenaires potentiels.",
                        image: "https://demodays2024.be/images/Visuals/2024/Demo_Days_2024-screen-083.jpg",
                        category: "Présentation",
                        author: "Équipe Koworkers",
                        created_at: new Date().toLocaleDateString('fr-FR'),
                        slug: "demo-days"
                    }
                ]);
            } finally {
                setLoading(false);
            }
        };

        fetchEvents();
    }, []);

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
                        <div className="h-8 bg-gray-300 rounded mb-4 mx-auto w-96 animate-pulse"></div>
                        <div className="h-4 bg-gray-300 rounded mb-12 mx-auto w-64 animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-3 gap-8">
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="bg-white shadow-sm hover:shadow-md overflow-hidden">
                                <div className="h-64 bg-gray-300 animate-pulse"></div>
                                <div className="p-8">
                                    <div className="h-6 bg-gray-300 mb-3 animate-pulse"></div>
                                    <div className="h-4 bg-gray-300 mb-6 animate-pulse"></div>
                                    <div className="flex items-center justify-between">
                                        <div className="flex items-center">
                                            <div className="w-10 h-10 bg-gray-300 mr-3 animate-pulse"></div>
                                            <div>
                                                <div className="h-4 bg-gray-300 w-20 mb-2 animate-pulse"></div>
                                                <div className="h-3 bg-gray-300 w-16 animate-pulse"></div>
                                            </div>
                                        </div>
                                        <div className="h-8 bg-gray-300 w-24 animate-pulse"></div>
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
        <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-16">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 rounded-full text-sm font-medium mb-4">
                        Événements inspirants
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                        Découvrez nos <span className="text-lime-600">événements</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Participez à nos workshops, hackathons et démonstrations pour développer vos compétences entrepreneuriales.
                    </p>
                </div>

                {/* Events grid */}
                <div className="grid md:grid-cols-3 gap-8">
                    {events.map((event, index) => (
                        <SimpleAnimate key={event.id}>
                            <div className="group bg-white shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                {/* Image avec overlay minimal */}
                                <div className="relative h-48 overflow-hidden">
                                    {event.image ? (
                                        <img 
                                            src={event.image} 
                                            alt={event.title}
                                            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                        />
                                    ) : (
                                        <div className="w-full h-full bg-gray-100 flex items-center justify-center">
                                            <svg className="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                    )}
                                    <div className="absolute inset-0 bg-gray-100"></div>
                                    
                                    {/* Tag minimaliste */}
                                    <div className="absolute top-4 left-4">
                                        <span className="inline-flex items-center px-3 py-1 text-xs font-medium bg-lime-400/20 text-lime-600 backdrop-blur-sm">
                                            <div className="w-1.5 h-1.5 bg-current mr-2"></div>
                                            {event.category}
                                        </span>
                                    </div>
                                </div>
                                
                                {/* Contenu principal */}
                                <div className="p-6">
                                    {/* Titre */}
                                    <h3 className="text-lg font-poppins-bold text-gray-900 mb-2 group-hover:text-lime-600 transition-colors line-clamp-2">
                                        {event.title}
                                    </h3>
                                    
                                    {/* Description */}
                                    <p className="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
                                        {event.description}
                                    </p>
                                    
                                    {/* Informations créateur */}
                                    <div className="flex items-center justify-between mb-4">
                                        <div className="flex items-center">
                                            <div className="w-8 h-8 bg-gray-100 flex items-center justify-center mr-3">
                                                <svg className="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p className="text-xs font-medium text-gray-900">{event.author}</p>
                                                <p className="text-xs text-gray-500">{event.created_at}</p>
                                            </div>
                                        </div>
                                        
                                        {/* Statut */}
                                        <div className="flex items-center text-xs text-gray-500">
                                            <div className="w-2 h-2 bg-lime-600 mr-2"></div>
                                            <span>{event.category}</span>
                                        </div>
                                    </div>
                                    
                                    {/* Bouton d'action minimaliste */}
                                    <button className="w-full group/btn flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg transition-all duration-200">
                                        <span className="text-sm font-medium text-gray-700 group-hover:text-black">En savoir plus</span>
                                        <svg className="w-4 h-4 ml-2 text-gray-400 group-hover:text-black group-hover/btn:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </SimpleAnimate>
                    ))}
                </div>
                
                {/* Bottom CTA - Design propre */}
                <div className="mt-20 text-center">
                    <button className="group inline-flex items-center px-8 py-4 bg-white shadow-sm text-gray-700 font-semibold hover:shadow-lg hover:text-black hover:bg-lime-400 transition-all duration-200 transform hover:-translate-y-0.5">
                        <span>Voir tous les événements</span>
                        <svg className="w-5 h-5 ml-3 text-gray-400 group-hover:text-black group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    );
}
