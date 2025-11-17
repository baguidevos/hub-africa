import { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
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
    const baseUrl = window.location.origin;
    // SVG component for user avatar
    const UserAvatar = () => (
        <svg
            className="w-full h-full text-gray-400"
            fill="currentColor"
            viewBox="0 0 24 24"
        >
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
        </svg>
    );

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

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-white">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                </div>

                <div className="max-w-7xl mx-auto relative z-10">
                    <div className="text-center mb-16">
                        <div className="h-8 bg-gray-300 mb-4 mx-auto w-96 animate-pulse"></div>
                        <div className="h-4 bg-gray-300 mb-12 mx-auto w-64 animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {[...Array(6)].map((_, i) => (
                            <div key={i} className="bg-white shadow-sm overflow-hidden">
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

    if (error) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-white">
                <div className="max-w-7xl mx-auto relative z-10 text-center">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                        Projets inspirants
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Découvrez les <span className="text-lime-600">projets innovants</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto mb-8">
                        Explorez les initiatives entrepreneuriales développées par notre communauté d'étudiants et d'entrepreneurs.
                    </p>
                    <div className="text-red-600">
                        <p>Erreur lors du chargement des projets: {error}</p>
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
                        Projets inspirants
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Découvrez les <span className="text-lime-600">projets innovants</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Explorez les initiatives entrepreneuriales développées par notre communauté d'étudiants et d'entrepreneurs.
                    </p>
                </div>

                {/* Projects grid */}
                {projects.length > 0 ? (
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {projects.slice(0, 6).map((project) => (
                            <div key={project.id} className="group bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                {/* Image avec overlay minimal */}
                                <div className="relative h-48 overflow-hidden">
                                    <img
                                        src={`${baseUrl}/public/storage/${project.image}`}
                                        // src={project.image}
                                        alt={project.title}
                                        className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                    />
                                    <div className="absolute inset-0 bg-gray-100"></div>

                                    {/* Tag minimaliste */}
                                    <div className="absolute top-4 left-4">
                                        <span className="inline-flex items-center px-3 py-1 text-xs font-medium bg-lime-400/20 text-lime-600 backdrop-blur-sm">
                                            <div className="w-1.5 h-1.5 bg-current mr-2"></div>
                                            {project.tag}
                                        </span>
                                    </div>

                                    {/* Progress minimal */}
                                    <div className="absolute bottom-4 left-4 right-4">
                                        <div className="flex items-center justify-between text-white text-xs font-medium mb-1">
                                            <span>Progression</span>
                                            <span>{project.progress}%</span>
                                        </div>
                                        <div className="w-full bg-white/20 h-1">
                                            <div
                                                className="h-1 bg-white transition-all duration-500"
                                                style={{ width: `${project.progress}%` }}
                                            ></div>
                                        </div>
                                    </div>
                                </div>

                                {/* Contenu principal */}
                                <div className="p-6">
                                    {/* Titre */}

                                    <div
                                        className="text-lg font-poppins-bold text-gray-900 mb-2 group-hover:text-lime-600 transition-colors line-clamp-2"
                                        dangerouslySetInnerHTML={{ __html: project.title }}
                                    />
                                    {/* Description */}
                                    <div
                                        className="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed"
                                        dangerouslySetInnerHTML={{ __html: project.description }}
                                    />

                                    {/* Informations créateur */}
                                    <div className="flex items-center justify-between mb-4">
                                        <div className="flex items-center">
                                            <div className="w-8 h-8 bg-gray-100 flex items-center justify-center mr-3">
                                                <UserAvatar />
                                            </div>
                                            <div>
                                                <p className="text-xs font-medium text-gray-900">{project.creator.name}</p>
                                                <p className="text-xs text-gray-500">{project.creator.role}</p>
                                            </div>
                                        </div>

                                        {/* Statut */}
                                        <div className="flex items-center text-xs text-gray-500">
                                            <div className="w-2 h-2 bg-lime-600 mr-2"></div>
                                            <span>{project.tag}</span>
                                        </div>
                                    </div>

                                    {/* Bouton d'action minimaliste */}
                                    <a
                                        href={`/projet/${project.id}`}
                                        className="w-full group/btn flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg transition-all duration-200"
                                    >
                                        <span className="text-sm font-medium text-gray-700 group-hover:text-black">Voir le projet</span>
                                        <svg className="w-4 h-4 ml-2 text-gray-400 group-hover:text-black group-hover/btn:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <EmptyState
                        icon={
                            <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        }
                        title="Aucun projet pour le moment"
                        description="Il n'y a pas encore de projets développés par notre communauté. Revenez bientôt pour découvrir les initiatives entrepreneuriales innovantes."
                    />
                )}

                {/* Bottom CTA */}
                {projects.length > 0 && (
                    <div className="mt-20 text-center">
                        <Link
                            href="/projets"
                            className="group inline-flex items-center px-8 py-4 bg-white shadow-sm text-gray-700 font-semibold hover:shadow-lg hover:text-black hover:bg-lime-400 transition-all duration-200 transform hover:-translate-y-0.5"
                        >
                            <span>Explorer tous les projets</span>
                            <svg className="w-5 h-5 ml-3 text-gray-400 group-hover:text-black group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>
                    </div>
                )}
            </div>
        </section>
    );
}
