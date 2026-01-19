import React, { useState, useEffect } from 'react';
import EmptyState from './ui/EmptyState';
import { Head } from '@inertiajs/react';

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
                setEvents([]);
            } finally {
                setLoading(false);
            }
        };

        fetchEvents();
    }, []);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-white">
                <div className="max-w-7xl mx-auto">
                    <div className="grid md:grid-cols-3 gap-12">
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="animate-pulse">
                                <div className="aspect-square bg-gray-200 rounded-3xl mb-6"></div>
                                <div className="h-4 bg-gray-200 w-24 mb-4 rounded"></div>
                                <div className="h-8 bg-gray-200 w-3/4 mb-4 rounded"></div>
                                <div className="h-4 bg-gray-200 w-full rounded"></div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-white">
            <Head title='Événements' />
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-20">
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                        Découvrez nos <span className="text-brand-primary">événements</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Participez à nos workshops, hackathons et démonstrations pour développer vos compétences entrepreneuriales.
                    </p>
                </div>

                {/* Events grid */}
                {events.length > 0 ? (
                    <div className="grid md:grid-cols-3 gap-12">
                        {events.map((event) => (
                            <div key={event.id} className="group cursor-pointer">
                                {/* Image Container */}
                                <div className="aspect-square rounded-[2rem] overflow-hidden mb-6 bg-gray-100 relative">
                                    {event.image ? (
                                        <img
                                            src={event.image}
                                            alt={event.title}
                                            className="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        />
                                    ) : (
                                        <div className="w-full h-full flex items-center justify-center bg-gray-50">
                                            <svg className="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                        </div>
                                    )}
                                </div>

                                {/* Content */}
                                <div className="space-y-3">
                                    {/* Category */}
                                    <div className="text-brand-secondary font-medium text-sm uppercase tracking-wide">
                                        {event.category}
                                    </div>

                                    {/* Title */}
                                    <h3 className="text-2xl font-bold text-gray-900 leading-tight group-hover:text-brand-secondary transition-colors">
                                        {event.title}
                                    </h3>

                                    {/* Description */}
                                    <div
                                        className="text-gray-600 leading-relaxed line-clamp-3"
                                        dangerouslySetInnerHTML={{ __html: event.description }}
                                    />
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="flex flex-col items-center justify-center py-20 px-6">
                        {/* Decorative Icon */}
                        <div className="relative mb-8">
                            <div className="w-32 h-32 bg-brand-primary/10 rounded-full flex items-center justify-center">
                                <div className="w-24 h-24 bg-brand-primary/20 rounded-full flex items-center justify-center">
                                    <svg className="w-12 h-12 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            </div>
                            {/* Floating decorative elements */}
                            <div className="absolute -top-2 -right-2 w-6 h-6 bg-brand-secondary/20 rounded-full"></div>
                            <div className="absolute -bottom-1 -left-3 w-4 h-4 bg-brand-primary/40 rounded-full"></div>
                        </div>

                        {/* Title */}
                        <h3 className="text-2xl font-bold text-gray-900 mb-4 text-center">
                            Aucun événement pour le moment
                        </h3>

                        {/* Description */}
                        <p className="text-gray-600 text-center max-w-md leading-relaxed">
                            Il n'y a pas encore d'événements programmés. Revenez bientôt pour découvrir nos prochains workshops, hackathons et démonstrations.
                        </p>
                    </div>
                )}

                {/* Bottom CTA */}
                {events.length > 0 && (
                    <div className="mt-20 text-center">
                        <button
                            onClick={() => window.location.href = '/all-events'}
                            className="inline-flex items-center px-8 py-4 bg-brand-primary text-black font-semibold rounded-lg hover:bg-brand-primary/90 transition-all duration-200 shadow-sm hover:shadow-md"
                        >
                            <span>Voir tous les événements</span>
                            <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                    </div>
                )}
            </div>
        </section>
    );
}
