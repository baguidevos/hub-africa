import { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import { ChevronLeft, ChevronRight } from 'lucide-react';
import EmptyState from './ui/EmptyState';

interface ProjectData {
    id: number;
    title: string;
    description: string;
    image: string;
    tag: string;
    progress: number;
    creator: {
        name: string;
        role: string;
        avatar: string | null;
    };
}

export default function Projects() {
    const [projects, setProjects] = useState<ProjectData[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);
    const [currentIndex, setCurrentIndex] = useState(0);
    const baseUrl = window.location.origin;

    useEffect(() => {
        const fetchProjects = async () => {
            try {
                const response = await fetch('/api/projets');
                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des projets');
                }
                const data = await response.json();
                setProjects(data);
            } catch (err) {
                setError(err instanceof Error ? err.message : 'Une erreur est survenue');
            } finally {
                setLoading(false);
            }
        };

        fetchProjects();
    }, []);

    // Nombre de cartes visibles selon la taille de l'écran
    const getVisibleCards = () => {
        if (typeof window !== 'undefined') {
            if (window.innerWidth >= 1024) return 3;
            if (window.innerWidth >= 768) return 2;
            return 1;
        }
        return 3;
    };

    const [visibleCards, setVisibleCards] = useState(3);

    useEffect(() => {
        const handleResize = () => setVisibleCards(getVisibleCards());
        handleResize();
        window.addEventListener('resize', handleResize);
        return () => window.removeEventListener('resize', handleResize);
    }, []);

    const maxIndex = Math.max(0, projects.length - visibleCards);

    const handlePrev = () => {
        setCurrentIndex(prev => Math.max(0, prev - 1));
    };

    const handleNext = () => {
        setCurrentIndex(prev => Math.min(maxIndex, prev + 1));
    };

    // Couleurs de catégorie - Updated to match the blue theme from the image mostly, but keeping variety if needed.
    // The image shows a consistent blue for categories. Let's use a nice blue default.
    const getCategoryColor = (tag: string) => {
        // Using a consistent blue style as per the design reference which looks cleaner
        return '#2F3284'; // brand-secondary
    };

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 bg-white">
                <div className="max-w-7xl mx-auto">
                    <div className="text-center mb-16">
                        <div className="h-10 bg-gray-200 rounded animate-pulse w-1/3 mx-auto mb-4"></div>
                        <div className="h-6 bg-gray-200 rounded animate-pulse w-1/2 mx-auto"></div>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {[...Array(3)].map((_, i) => (
                            <div key={i} className="bg-white animate-pulse">
                                <div className="aspect-square bg-gray-200 rounded-2xl mb-6"></div>
                                <div className="h-4 bg-gray-200 rounded w-20 mb-3"></div>
                                <div className="h-8 bg-gray-200 rounded mb-3"></div>
                                <div className="h-6 bg-gray-200 rounded w-5/6"></div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    if (error) {
        return (
            <section className="py-24 px-6 lg:px-16 bg-white">
                <div className="max-w-7xl mx-auto text-center">
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 mb-6">
                        Découvrez nos projets
                    </h2>
                    <div className="text-red-600">
                        <p>Erreur lors du chargement des projets: {error}</p>
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 bg-white">
            <div className="max-w-7xl mx-auto">
                {/* Header Section */}
                <div className="text-center mb-16 max-w-3xl mx-auto">
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Découvrez les projets de notre communauté
                    </h2>
                    <p className="text-lg text-gray-600">
                        Explorez les initiatives entrepreneuriales développées par notre communauté d'étudiants et d'entrepreneurs.
                    </p>
                </div>

                {/* Projects Grid/Carousel */}
                <div className="relative">
                    {/* Navigation Buttons - Positioned outside or top right if needed, but for now let's keep them simple or hide if not needed */}
                    {projects.length > visibleCards && (
                        <div className="flex justify-end gap-2 mb-6">
                            <button
                                onClick={handlePrev}
                                disabled={currentIndex === 0}
                                className={`w-10 h-10 border border-gray-300 rounded-full flex items-center justify-center transition-all duration-200 ${currentIndex === 0
                                    ? 'opacity-40 cursor-not-allowed'
                                    : 'hover:bg-gray-100 hover:border-gray-400'
                                    }`}
                                aria-label="Précédent"
                            >
                                <ChevronLeft className="w-5 h-5 text-gray-700" />
                            </button>
                            <button
                                onClick={handleNext}
                                disabled={currentIndex >= maxIndex}
                                className={`w-10 h-10 border border-gray-300 rounded-full flex items-center justify-center transition-all duration-200 ${currentIndex >= maxIndex
                                    ? 'opacity-40 cursor-not-allowed'
                                    : 'hover:bg-gray-100 hover:border-gray-400'
                                    }`}
                                aria-label="Suivant"
                            >
                                <ChevronRight className="w-5 h-5 text-gray-700" />
                            </button>
                        </div>
                    )}

                    {projects.length === 0 ? (
                        <EmptyState
                            icon={
                                <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            }
                            title="Aucun projet pour le moment"
                            description="Il n'y a pas encore de projets développés par notre communauté. Revenez bientôt pour découvrir les initiatives entrepreneuriales innovantes."
                        />
                    ) : (
                        <div className="overflow-hidden">
                            <div
                                className="flex gap-8 transition-transform duration-500 ease-out"
                                style={{
                                    transform: `translateX(-${currentIndex * (100 / visibleCards)}%)`
                                }}
                            >
                                {projects.map((project) => (
                                    <Link
                                        key={project.id}
                                        href={`/projet/${project.id}`}
                                        className="flex-shrink-0 group cursor-pointer"
                                        style={{
                                            width: `calc(${100 / visibleCards}% - ${(visibleCards - 1) * 32 / visibleCards}px)`
                                        }}
                                    >
                                        {/* Image */}
                                        <div className="aspect-square mb-6 overflow-hidden rounded-2xl bg-gray-100">
                                            <img
                                                src={`${baseUrl}/public/storage/${project.image}`}
                                                alt={project.title}
                                                className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                            />
                                        </div>

                                        {/* Content */}
                                        <div className="space-y-3">
                                            <span className="text-sm font-bold text-brand-secondary uppercase tracking-wide">
                                                {project.tag}
                                            </span>

                                            <h3
                                                className="text-2xl font-bold text-gray-900 leading-tight group-hover:text-brand-secondary transition-colors line-clamp-2"
                                                dangerouslySetInnerHTML={{ __html: project.title }}
                                            />

                                            <p
                                                className="text-base text-gray-600 line-clamp-3 leading-relaxed"
                                                dangerouslySetInnerHTML={{ __html: project.description }}
                                            />
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        </div>
                    )}
                </div>

                {/* View All Link - Centered at bottom */}
                {projects.length > 0 && (
                    <div className="text-center mt-12">
                        <Link
                            href="/projets"
                            className="inline-flex items-center justify-center gap-2 px-8 py-4 bg-brand-primary text-black font-bold rounded-xl shadow-lg hover:shadow-xl hover:bg-brand-primary/90 transition-all duration-300 hover:scale-105"
                        >
                            Voir tous les projets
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
