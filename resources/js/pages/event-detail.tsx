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

export default function EventDetail() {
    const [event, setEvent] = useState<Event | null>(null);
    const [loading, setLoading] = useState(true);
    const [participating, setParticipating] = useState(false);

    useEffect(() => {
        // Récupérer l'ID de l'événement depuis l'URL
        const urlParams = new URLSearchParams(window.location.search);
        const eventId = urlParams.get('id') || '1';

        const fetchEvent = async () => {
            try {
                // Récupérer les événements depuis l'API pour trouver celui correspondant
                const eventsResponse = await fetch('/api/events');
                const events = await eventsResponse.json();
                console.log('Events récupérés:', events);
                console.log('EventId recherché:', eventId);
                
                const foundEvent = events.find((e: Event) => e.id.toString() === eventId);
                console.log('Event trouvé:', foundEvent);
                
                if (foundEvent) {
                    setEvent(foundEvent);
                } else {
                    setEvent(null);
                }
            } catch (error) {
                console.error('Erreur lors du chargement des événements:', error);
                setEvent(null);
            } finally {
                setLoading(false);
            }
        };

        fetchEvent();
    }, []);

    const handleParticipate = () => {
        setParticipating(true);
        // Ici, vous pouvez ajouter la logique pour s'inscrire à l'événement
        setTimeout(() => {
            setParticipating(false);
            alert('Inscription réussie ! Vous recevrez un email de confirmation.');
        }, 1000);
    };

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-4xl mx-auto">
                        <div className="h-8 bg-gray-300 rounded mb-4 animate-pulse"></div>
                        <div className="h-4 bg-gray-300 rounded mb-8 w-2/3 animate-pulse"></div>
                        <div className="h-64 bg-gray-300 rounded mb-8 animate-pulse"></div>
                        <div className="space-y-4">
                            <div className="h-4 bg-gray-300 rounded animate-pulse"></div>
                            <div className="h-4 bg-gray-300 rounded animate-pulse"></div>
                            <div className="h-4 bg-gray-300 rounded w-3/4 animate-pulse"></div>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (!event) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-4xl mx-auto text-center">
                        <h1 className="text-2xl font-bold text-gray-900 mb-4">Événement non trouvé</h1>
                        <p className="text-gray-600 mb-8">L'événement que vous recherchez n'existe pas ou a été supprimé.</p>
                        <p className="text-sm text-gray-500">Vérifiez l'ID dans l'URL ou consultez la console pour plus de détails.</p>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50">
            <Head title={`${event.title} - Koworkers`} />
            <AppBar showBackButton={false} />
            
            <div className="pt-24 pb-16 px-6 lg:px-16">
                <div className="max-w-4xl mx-auto">
                    {/* Header */}
                    <div className="mb-8">
                        <div className="flex items-center mb-4">
                            <span className="inline-flex items-center px-3 py-1 text-xs font-medium bg-lime-400/20 text-lime-600 rounded-full">
                                <div className="w-1.5 h-1.5 bg-current mr-2"></div>
                                {event.category}
                            </span>
                        </div>
                        
                        <h1 className="text-3xl lg:text-4xl font-poppins-bold text-gray-900 mb-4">
                            {event.title}
                        </h1>
                        
                    </div>

                    {/* Image */}
                    <div className="mb-8">
                        <img 
                            src={event.image} 
                            alt={event.title}
                            className="w-full h-64 lg:h-80 object-cover shadow-lg"
                        />
                    </div>

                    {/* Description */}
                    <div className="mb-8">
                        <h2 className="text-xl font-semibold text-gray-900 mb-4">Description</h2>
                        <p className="text-gray-700 leading-relaxed">
                            {event.description}
                        </p>
                    </div>

                    {/* Informations de l'événement */}
                    <div className="mb-8">
                        <h2 className="text-xl font-semibold text-gray-900 mb-6">Informations de l'événement</h2>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {/* Date de début */}
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center mb-3">
                                    <div className="w-10 h-10 bg-gray-100 flex items-center justify-center mr-3">
                                        <svg className="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <span className="text-sm font-medium text-gray-600">Date de début</span>
                                </div>
                                <p className="text-gray-900 font-bold text-lg">
                                    {event.date_debut ? new Date(event.date_debut).toLocaleDateString('fr-FR') : 'Non définie'}
                                </p>
                            </div>
                            
                            {/* Date de fin */}
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center mb-3">
                                    <div className="w-10 h-10 bg-gray-100 flex items-center justify-center mr-3">
                                        <svg className="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <span className="text-sm font-medium text-gray-600">Date de fin</span>
                                </div>
                                <p className="text-gray-900 font-bold text-lg">
                                    {event.date_fin ? new Date(event.date_fin).toLocaleDateString('fr-FR') : 'Non définie'}
                                </p>
                            </div>
                            
                            {/* Lieu */}
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center mb-3">
                                    <div className="w-10 h-10 bg-gray-100 flex items-center justify-center mr-3">
                                        <svg className="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <span className="text-sm font-medium text-gray-600">Lieu</span>
                                </div>
                                <p className="text-gray-900 font-bold text-lg">{event.lieu || 'Non défini'}</p>
                            </div>
                            
                            {/* Statut */}
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center mb-3">
                                    <div className="w-10 h-10 bg-gray-100 flex items-center justify-center mr-3">
                                        <svg className="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <span className="text-sm font-medium text-gray-600">Statut</span>
                                </div>
                                <p className="text-gray-900 font-bold text-lg capitalize">
                                    {event.statut ? event.statut.toLowerCase().replace('_', ' ') : 'Non défini'}
                                </p>
                            </div>
                            
                            {/* Max participants */}
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center mb-3">
                                    <div className="w-10 h-10 bg-gray-100 flex items-center justify-center mr-3">
                                        <svg className="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                                        </svg>
                                    </div>
                                    <span className="text-sm font-medium text-gray-600">Max participants</span>
                                </div>
                                <p className="text-gray-900 font-bold text-lg">{event.max_participants || 'Non défini'}</p>
                            </div>
                        </div>
                    </div>

                    {/* Informations pratiques */}
                    {event.max_participants && (
                        <div className="mb-8">
                            <h2 className="text-xl font-semibold text-gray-900 mb-4">Participants</h2>
                            <div className="bg-white p-6 shadow-sm">
                                <div className="flex items-center justify-between mb-2">
                                    <span className="text-sm text-gray-600">Inscrits</span>
                                    <span className="font-semibold text-lime-600">
                                        {event.current_participants || 0} / {event.max_participants}
                                    </span>
                                </div>
                                <div className="w-full bg-gray-200 rounded-full h-2">
                                    <div 
                                        className="bg-lime-400 h-2 rounded-full" 
                                        style={{ width: `${((event.current_participants || 0) / event.max_participants) * 100}%` }}
                                    ></div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Bouton d'inscription */}
                    <div className="text-center">
                        <button
                            onClick={handleParticipate}
                            disabled={participating || (event.max_participants && (event.current_participants || 0) >= event.max_participants)}
                            className={`px-8 py-4 font-semibold text-lg transition-colors ${
                                participating 
                                    ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                                    : (event.max_participants && (event.current_participants || 0) >= event.max_participants)
                                    ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                                    : 'bg-lime-400 text-black hover:bg-lime-500'
                            }`}
                        >
                            {participating 
                                ? 'Inscription en cours...' 
                                : (event.max_participants && (event.current_participants || 0) >= event.max_participants)
                                ? 'Complet'
                                : 'S\'inscrire à l\'événement'
                            }
                        </button>
                    </div>

                </div>
            </div>

            <Footer />
        </div>
    );
}
