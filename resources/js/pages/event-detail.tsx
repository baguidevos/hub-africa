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
    date?: string;
    location?: string;
    price?: string;
    max_participants?: number;
    current_participants?: number;
    requirements?: string[];
    agenda?: string[];
    speakers?: Array<{
        name: string;
        title: string;
        company: string;
        bio: string;
        image?: string;
    }>;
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
                const response = await fetch(`/api/events/${eventId}`);
                const data = await response.json();
                setEvent(data);
            } catch (error) {
                console.error('Erreur lors du chargement de l\'événement:', error);
                // Récupérer les événements depuis l'API pour trouver celui correspondant
                try {
                    const eventsResponse = await fetch('/api/events');
                    const events = await eventsResponse.json();
                    const foundEvent = events.find((e: Event) => e.id.toString() === eventId);
                    
                    if (foundEvent) {
                        // Utiliser uniquement les données récupérées de la BD
                        setEvent(foundEvent);
                    } else {
                        setEvent(null);
                    }
                } catch (fallbackError) {
                    console.error('Erreur lors du chargement de fallback:', fallbackError);
                    setEvent(null);
                }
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
                        
                        <div className="flex flex-wrap items-center gap-4 text-sm text-gray-600 mb-6">
                            {event.date && (
                                <div className="flex items-center">
                                    <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                    </svg>
                                    {event.date}
                                </div>
                            )}
                            {event.location && (
                                <div className="flex items-center">
                                    <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                    </svg>
                                    {event.location}
                                </div>
                            )}
                            {event.price && (
                                <div className="flex items-center">
                                    <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clipRule="evenodd" />
                                    </svg>
                                    {event.price}
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Image */}
                    <div className="mb-8">
                        <img 
                            src={event.image} 
                            alt={event.title}
                            className="w-full h-64 lg:h-80 object-cover rounded-lg shadow-lg"
                        />
                    </div>

                    {/* Description */}
                    <div className="mb-8">
                        <h2 className="text-xl font-semibold text-gray-900 mb-4">Description</h2>
                        <p className="text-gray-700 leading-relaxed">
                            {event.description}
                        </p>
                    </div>


                    {/* Bouton d'inscription */}
                    <div className="text-center">
                        <button
                            onClick={handleParticipate}
                            disabled={participating || (event.max_participants && (event.current_participants || 0) >= event.max_participants)}
                            className={`px-8 py-4 rounded-lg font-semibold text-lg transition-colors ${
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
