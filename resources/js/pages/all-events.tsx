import React, { useState, useEffect } from 'react';
import { Head } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

interface Event {
    id: number;
    title: string;
    description: string;
    image: string;
    category: string;
    author: string;
    created_at: string | null;
    slug: string;
    date_debut?: string;
    date_fin?: string;
    lieu?: string;
    statut?: string;
    max_participants?: number;
    current_participants?: number;
}

export default function AllEvents() {
    const [events, setEvents] = useState<Event[]>([]);
    const [loading, setLoading] = useState(true);
    const [filter, setFilter] = useState('all');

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

    const filteredEvents = filter === 'all' 
        ? events 
        : events.filter(event => event.category.toLowerCase() === filter.toLowerCase());

    const categories = ['all', ...Array.from(new Set(events.map(event => event.category)))];

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-7xl mx-auto">
                        <div className="text-center mb-16">
                            <div className="h-8 bg-gray-300 rounded mb-4 mx-auto w-96 animate-pulse"></div>
                            <div className="h-4 bg-gray-300 rounded mb-12 mx-auto w-64 animate-pulse"></div>
                        </div>
                        <div className="grid md:grid-cols-3 gap-8">
                            {[...Array(6)].map((_, i) => (
                                <div key={i} className="bg-white shadow-sm overflow-hidden">
                                    <div className="h-64 bg-gray-300 animate-pulse"></div>
                                    <div className="p-6">
                                        <div className="h-6 bg-gray-300 mb-3 animate-pulse"></div>
                                        <div className="h-4 bg-gray-300 mb-6 animate-pulse"></div>
                                        <div className="h-8 bg-gray-300 w-24 animate-pulse"></div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50">
            <Head title="Tous les événements - Koworkers" />
            <AppBar showBackButton={false} />
            
            <div className="pt-24 pb-16 px-6 lg:px-16">
                <div className="max-w-7xl mx-auto">
                    {/* Header */}
                    <div className="text-center mb-16">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                            Événements inspirants
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                            Tous nos <span className="text-lime-600">événements</span>
                        </h1>
                        <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                            Découvrez tous nos événements : workshops, hackathons, démonstrations et bien plus encore.
                        </p>
                    </div>

                    {/* Filters */}
                    <div className="flex flex-wrap justify-center gap-4 mb-12">
                        {categories.map((category) => (
                            <button
                                key={category}
                                onClick={() => setFilter(category)}
                                className={`px-6 py-2 font-medium transition-all duration-200 ${
                                    filter === category
                                        ? 'bg-lime-400 text-black'
                                        : 'bg-white text-gray-600 hover:bg-gray-100'
                                }`}
                            >
                                {category === 'all' ? 'Tous' : category}
                            </button>
                        ))}
                    </div>

                    {/* Events grid */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {filteredEvents.map((event) => (
                            <div key={event.id} className="group bg-white shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                {/* Image */}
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
                                    
                                    {/* Category tag */}
                                    <div className="absolute top-4 left-4">
                                        <span className="inline-flex items-center px-3 py-1 text-xs font-medium bg-lime-400/20 text-lime-600 backdrop-blur-sm">
                                            <div className="w-1.5 h-1.5 bg-current mr-2"></div>
                                            {event.category}
                                        </span>
                                    </div>
                                </div>
                                
                                {/* Content */}
                                <div className="p-6">
                                    {/* Title */}
                                    <h3 className="text-lg font-poppins-bold text-gray-900 mb-2 group-hover:text-lime-600 transition-colors line-clamp-2">
                                        {event.title}
                                    </h3>
                                    
                                    {/* Description */}
                                    <p className="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
                                        {event.description}
                                    </p>
                                    
                                    {/* Event details */}
                                    {event.date_debut && (
                                        <div className="mb-3">
                                            <div className="flex items-center text-xs text-gray-500">
                                                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                                </svg>
                                                {new Date(event.date_debut).toLocaleDateString('fr-FR')}
                                            </div>
                                        </div>
                                    )}
                                    
                                    {event.lieu && (
                                        <div className="mb-3">
                                            <div className="flex items-center text-xs text-gray-500">
                                                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                                </svg>
                                                {event.lieu}
                                            </div>
                                        </div>
                                    )}
                                    
                                    {/* Author info */}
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
                                        
                                        {/* Status */}
                                        <div className="flex items-center text-xs text-gray-500">
                                            <div className="w-2 h-2 bg-lime-600 mr-2"></div>
                                            <span>{event.category}</span>
                                        </div>
                                    </div>
                                    
                                    {/* Action button */}
                                    <button 
                                        onClick={() => window.location.href = `/event-detail?id=${event.id}`}
                                        className="w-full group/btn flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg transition-all duration-200"
                                    >
                                        <span className="text-sm font-medium text-gray-700 group-hover:text-black">En savoir plus</span>
                                        <svg className="w-4 h-4 ml-2 text-gray-400 group-hover:text-black group-hover/btn:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* No events message */}
                    {filteredEvents.length === 0 && (
                        <div className="text-center py-16">
                            <svg className="w-16 h-16 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <h3 className="text-xl font-semibold text-gray-900 mb-2">Aucun événement trouvé</h3>
                            <p className="text-gray-600">Aucun événement ne correspond à votre filtre.</p>
                        </div>
                    )}
                </div>
            </div>

            <Footer />
        </div>
    );
}
