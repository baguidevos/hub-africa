import React, { useState, useEffect } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import RegistrationModal from '../components/RegistrationModal';

interface Activite {
    id: number;
    titre: string;
    description?: string;
    date_debut?: string;
    date_fin?: string;
    lieu?: string;
}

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
    activites?: Activite[];
}

export default function EventDetail({ event, mail }: { event: Event, mail: any }) {
    const [participating, setParticipating] = useState(false);
    const [showRegisterModal, setShowRegisterModal] = useState(false);
    const [currentParticipants, setCurrentParticipants] = useState(event?.current_participants || 0);

    useEffect(() => {
        if (event) {
            setCurrentParticipants(event.current_participants || 0);
        }
    }, [event]);

    const handleParticipate = () => {

        console.log(mail);
        setShowRegisterModal(true);
    };

    if (!event) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-4xl mx-auto text-center">
                        <h1 className="text-2xl font-bold text-gray-900 mb-4">Événement non trouvé</h1>
                        <p className="text-gray-600 mb-8">L'événement que vous recherchez n'existe pas ou a été supprimé.</p>
                        <Link
                            href="/all-events"
                            className="inline-flex items-center px-6 py-3 bg-lime-400 text-black font-semibold rounded-lg hover:bg-lime-500 transition-colors"
                        >
                            Retour aux événements
                        </Link>
                    </div>
                </div>
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50">
            <Head title={`${event.title} - Hub-Africa`} />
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
                                            <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" />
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
                                        {currentParticipants} / {event.max_participants}
                                    </span>
                                </div>
                                <div className="w-full bg-gray-200 rounded-full h-2">
                                    <div
                                        className="bg-lime-400 h-2 rounded-full"
                                        style={{ width: `${(currentParticipants / event.max_participants) * 100}%` }}
                                    ></div>
                                </div>
                            </div>
                        </div>
                    )}

                    {/* Activités */}
                    {event.activites && event.activites.length > 0 && (
                        <div className="mb-8">
                            <h2 className="text-xl font-semibold text-gray-900 mb-6">Programme de l'événement</h2>
                            <div className="space-y-4">
                                {event.activites.map((activite, index) => (
                                    <div key={activite.id} className="bg-white p-6 shadow-sm border-l-4 border-lime-400">
                                        <div className="flex items-start gap-4">
                                            {/* Numéro */}
                                            <div className="flex-shrink-0 w-10 h-10 bg-lime-400 flex items-center justify-center font-bold text-black text-sm">
                                                {index + 1}
                                            </div>
                                            <div className="flex-1">
                                                <h3 className="font-bold text-gray-900 mb-1">{activite.titre}</h3>
                                                {activite.description && (
                                                    <p className="text-gray-600 text-sm mb-3 leading-relaxed">{activite.description}</p>
                                                )}
                                                <div className="flex flex-wrap gap-4 text-xs text-gray-500">
                                                    {activite.date_debut && (
                                                        <div className="flex items-center gap-1">
                                                            <svg className="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                                            </svg>
                                                            <span>{new Date(activite.date_debut).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                                                            {activite.date_fin && (
                                                                <span>→ {new Date(activite.date_fin).toLocaleDateString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</span>
                                                            )}
                                                        </div>
                                                    )}
                                                    {activite.lieu && (
                                                        <div className="flex items-center gap-1">
                                                            <svg className="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                                                <path fillRule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clipRule="evenodd" />
                                                            </svg>
                                                            <span>{activite.lieu}</span>
                                                        </div>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    )}

                    {/* Bouton d'inscription */}
                    <div className="text-center">
                        <button
                            onClick={handleParticipate}
                            disabled={participating || (!!event.max_participants && currentParticipants >= event.max_participants)}
                            className={`px-8 py-4 font-semibold text-lg transition-colors ${participating
                                ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                                : (!!event.max_participants && currentParticipants >= event.max_participants)
                                    ? 'bg-gray-400 text-gray-600 cursor-not-allowed'
                                    : 'bg-lime-400 text-black hover:bg-lime-500'
                                }`}
                        >
                            {participating
                                ? 'Inscription en cours...'
                                : (!!event.max_participants && currentParticipants >= event.max_participants)
                                    ? 'Complet'
                                    : 'S\'inscrire à l\'événement'
                            }
                        </button>
                    </div>
                    <RegistrationModal
                        isOpen={showRegisterModal}
                        onClose={() => setShowRegisterModal(false)}
                        eventId={event.id}
                        onSuccess={() => {
                            setCurrentParticipants(prev => prev + 1);
                        }}
                    />
                </div>
            </div>

            <Footer mail={mail} />
        </div>
    );
}
