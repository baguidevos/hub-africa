import { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import EmptyState from './ui/EmptyState';
import { ArrowRight, Building2, MapPin } from 'lucide-react';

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
                const response = await fetch('/api/saes');
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                const data = await response.json();
                setStructures(data);
            } catch (err) {
                console.error('Error fetching SAEs:', err);
                setStructures([]);
            } finally {
                setLoading(false);
            }
        };

        fetchSaes();
    }, []);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 bg-gray-50">
                <div className="max-w-7xl mx-auto">
                    <div className="text-center mb-16">
                        <div className="h-4 bg-gray-200 rounded w-32 mx-auto mb-4 animate-pulse"></div>
                        <div className="h-10 bg-gray-200 rounded w-2/3 mx-auto mb-6 animate-pulse"></div>
                        <div className="h-4 bg-gray-200 rounded w-1/2 mx-auto animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="bg-white rounded-2xl p-6 shadow-sm animate-pulse">
                                <div className="flex items-center gap-4 mb-6">
                                    <div className="w-16 h-16 bg-gray-200 rounded-xl"></div>
                                    <div className="flex-1">
                                        <div className="h-5 bg-gray-200 rounded w-3/4 mb-2"></div>
                                        <div className="h-4 bg-gray-200 rounded w-1/2"></div>
                                    </div>
                                </div>
                                <div className="space-y-2 mb-6">
                                    <div className="h-4 bg-gray-200 rounded w-full"></div>
                                    <div className="h-4 bg-gray-200 rounded w-5/6"></div>
                                </div>
                                <div className="h-10 bg-gray-200 rounded w-full"></div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    if (error) {
        return null; // Or a minimal error state
    }

    return (
        <section className="py-24 px-6 lg:px-16 bg-gray-50">
            <div className="max-w-7xl mx-auto">
                {/* Header */}
                <div className="text-center mb-16 max-w-3xl mx-auto">
                    <span className="inline-block px-4 py-1.5 bg-brand-secondary/10 text-brand-secondary text-sm font-semibold rounded-full mb-6">
                        Écosystème
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Structures d'accompagnement
                    </h2>
                    <p className="text-lg text-gray-600 leading-relaxed">
                        Découvrez les incubateurs, fablabs et structures qui transforment les idées en entreprises à succès.
                    </p>
                </div>

                {/* Grid */}
                {structures.length > 0 ? (
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {structures.slice(0, 6).map((structure) => (
                            <Link
                                key={structure.id}
                                href={`/sae/${structure.id}`}
                                className="group bg-white rounded-2xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full"
                            >
                                {/* Card Header */}
                                <div className="flex items-start gap-5 mb-6">
                                    <div className="relative flex-shrink-0">
                                        <img
                                            src={structure.logo}
                                            alt={structure.title}
                                            className="w-16 h-16 object-contain rounded-xl border border-gray-100 bg-white p-1"
                                        />
                                    </div>
                                    <div>
                                        <h3 className="text-xl font-bold text-gray-900 group-hover:text-brand-secondary transition-colors line-clamp-2">
                                            {structure.title}
                                        </h3>
                                        <div className="flex items-center text-sm text-gray-500 mt-1">
                                            <Building2 className="w-3.5 h-3.5 mr-1.5" />
                                            <span className="line-clamp-1">{structure.university}</span>
                                        </div>
                                    </div>
                                </div>

                                {/* Description */}
                                <div
                                    className="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3 flex-grow"
                                    dangerouslySetInnerHTML={{ __html: structure.description }}
                                />

                                {/* Tags */}
                                <div className="flex flex-wrap gap-2 mb-6">
                                    {structure.tags.slice(0, 3).map((tag, idx) => (
                                        <span
                                            key={idx}
                                            className="px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-medium rounded-md group-hover:bg-brand-secondary/5 group-hover:text-brand-secondary transition-colors"
                                        >
                                            {tag}
                                        </span>
                                    ))}
                                    {structure.tags.length > 3 && (
                                        <span className="px-2.5 py-1 bg-gray-100 text-gray-500 text-xs font-medium rounded-md">
                                            +{structure.tags.length - 3}
                                        </span>
                                    )}
                                </div>

                                {/* Footer Action */}
                                <div className="mt-auto pt-6 border-t border-gray-100 flex items-center justify-between text-sm font-semibold text-brand-secondary">
                                    <span>Découvrir la structure</span>
                                    <ArrowRight className="w-4 h-4 transform group-hover:translate-x-1 transition-transform" />
                                </div>
                            </Link>
                        ))}
                    </div>
                ) : (
                    <EmptyState
                        icon={<Building2 className="w-12 h-12 text-gray-300" />}
                        title="Aucune structure"
                        description="Les structures d'accompagnement seront bientôt disponibles."
                    />
                )}

                {/* View All Button */}
                {structures.length > 0 && (
                    <div className="text-center mt-12">
                        <Link
                            href="/structures"
                            className="inline-flex items-center justify-center gap-2 px-8 py-4 bg-brand-primary text-black font-bold rounded-xl shadow-lg hover:shadow-xl hover:bg-brand-primary/90 transition-all duration-300 hover:scale-105"
                        >
                            Voir toutes les structures
                            <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>
                    </div>
                )}
            </div>
        </section>
    );
}
