import { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import EmptyState from './ui/EmptyState';
import { Calendar, ArrowRight, FileText } from 'lucide-react';

interface Article {
    id: number;
    title: string;
    description: string;
    image: string;
    category: string;
    author: string;
    created_at: string | null;
    slug: string;
}

export default function Articles() {
    const [articles, setArticles] = useState<Article[]>([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchArticles = async () => {
            try {
                const response = await fetch('/api/articles');
                const data = await response.json();
                setArticles(data);
            } catch (error) {
                console.error('Erreur lors du chargement des articles:', error);
                setArticles([]);
            } finally {
                setLoading(false);
            }
        };

        fetchArticles();
    }, []);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 bg-white">
                <div className="max-w-7xl mx-auto">
                    <div className="text-center mb-16">
                        <div className="h-4 bg-gray-200 rounded w-32 mx-auto mb-4 animate-pulse"></div>
                        <div className="h-10 bg-gray-200 rounded w-2/3 mx-auto mb-6 animate-pulse"></div>
                    </div>
                    <div className="grid md:grid-cols-3 gap-8">
                        {[1, 2, 3].map((i) => (
                            <div key={i} className="bg-white rounded-2xl overflow-hidden shadow-sm animate-pulse">
                                <div className="h-48 bg-gray-200"></div>
                                <div className="p-6 space-y-4">
                                    <div className="h-4 bg-gray-200 w-1/3 rounded"></div>
                                    <div className="h-6 bg-gray-200 w-full rounded"></div>
                                    <div className="h-4 bg-gray-200 w-full rounded"></div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 bg-white">
            <div className="max-w-7xl mx-auto">
                {/* Section Header */}
                <div className="text-center mb-16 max-w-3xl mx-auto">
                    <span className="inline-block px-4 py-1.5 bg-brand-secondary/5 text-brand-secondary text-sm font-semibold rounded-full mb-6">
                        Actualités
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Dernières <span className="text-brand-secondary">Actualités</span>
                    </h2>
                    <p className="text-lg text-gray-600 leading-relaxed">
                        Restez informé des dernières nouvelles, conseils et opportunités de l'écosystème entrepreneurial.
                    </p>
                </div>

                {/* Articles Grid */}
                {articles.length > 0 ? (
                    <div className="grid md:grid-cols-3 gap-8">
                        {articles.map((article) => (
                            <Link
                                key={article.id}
                                href={`/article/${article.slug}`}
                                className="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 flex flex-col h-full"
                            >
                                {/* Image Container */}
                                <div className="relative h-56 overflow-hidden">
                                    <img
                                        src={article.image}
                                        alt={article.title}
                                        className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
                                    />
                                    <div className="absolute top-4 left-4">
                                        <span className="px-3 py-1 bg-white/90 backdrop-blur-sm text-brand-secondary text-xs font-bold rounded-full shadow-sm">
                                            {article.category || 'Actualité'}
                                        </span>
                                    </div>
                                </div>

                                {/* Content */}
                                <div className="p-6 flex flex-col flex-grow">
                                    {/* Meta */}
                                    <div className="flex items-center text-sm text-gray-500 mb-4 space-x-4">
                                        <div className="flex items-center">
                                            <Calendar className="w-4 h-4 mr-2 text-brand-secondary" />
                                            {article.created_at || 'Récemment'}
                                        </div>
                                    </div>

                                    {/* Title */}
                                    <h3 className="text-xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-brand-secondary transition-colors line-clamp-2">
                                        {article.title}
                                    </h3>

                                    {/* Description */}
                                    <div
                                        className="text-gray-600 text-sm leading-relaxed mb-6 line-clamp-3 flex-grow"
                                        dangerouslySetInnerHTML={{ __html: article.description }}
                                    />

                                    {/* Footer */}
                                    <div className="pt-6 border-t border-gray-100 mt-auto flex items-center text-brand-secondary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                                        Lire l'article
                                        <ArrowRight className="w-4 h-4 ml-2" />
                                    </div>
                                </div>
                            </Link>
                        ))}
                    </div>
                ) : (
                    <EmptyState
                        icon={<FileText className="w-12 h-12 text-gray-300" />}
                        title="Aucun article publié"
                        description="Il n'y a pas encore d'articles publiés. Revenez bientôt pour découvrir nos dernières actualités."
                    />
                )}

                {/* View All Button */}
                {articles.length > 0 && (
                    <div className="mt-16 text-center">
                        <Link
                            href="/articles"
                            className="inline-flex items-center justify-center px-8 py-3 border border-gray-300 shadow-sm text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-secondary transition-all"
                        >
                            Voir tous les articles
                        </Link>
                    </div>
                )}
            </div>
        </section>
    );
}