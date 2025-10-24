import React, { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import EmptyState from './ui/EmptyState';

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
                // En cas d'erreur, garder la liste vide pour afficher l'état vide
                setArticles([]);
            } finally {
                setLoading(false);
            }
        };

        fetchArticles();
    }, []);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-white">
                <div className="max-w-7xl mx-auto relative z-10">
                    <h2 className="text-4xl font-poppins-bold text-gray-900 mb-16 text-center">ACTUALITÉS</h2>
                    <div className="grid md:grid-cols-3 gap-8">
                        {[1, 2, 3].map((i) => (
                            <div key={i} className="bg-white shadow-sm p-0 animate-pulse">
                                <div className="h-48 bg-gray-200"></div>
                                <div className="p-6">
                                    <div className="h-4 bg-gray-200 mb-3"></div>
                                    <div className="h-6 bg-gray-200 mb-4"></div>
                                    <div className="h-4 bg-gray-200"></div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>
        );
    }

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-white">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section Title */}
                <h2 className="text-4xl font-poppins-bold text-gray-900 mb-16 text-center">ACTUALITÉS</h2>

                {/* Articles Grid */}
                {articles.length > 0 ? (
                    <div className="grid md:grid-cols-3 gap-8">
                        {articles.map((article) => (
                        <div key={article.id} className="bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                            {/* Article Image */}
                            <div className="w-full h-48 overflow-hidden">
                                <img 
                                    src={article.image} 
                                    alt={article.title}
                                    className="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                />
                            </div>
                            
                            {/* Article Content */}
                            <div className="p-6">
                                {/* Article Date */}
                                <div className="text-sm text-gray-500 mb-2">
                                    {article.created_at}
                                </div>

                                {/* Article Title */}
                                <h3 className="text-lg font-poppins-bold text-gray-900 mb-3 leading-tight hover:text-[] transition-colors">
                                    {article.title}
                                </h3>
                                
                                {/* Article Description */}
                                <div 
                                    className="text-sm text-gray-600 leading-relaxed mb-4"
                                    dangerouslySetInnerHTML={{ __html: article.description }}
                                />
                                
                                {/* Read More Button */}
                                <Link 
                                    href={`/article/${article.slug}`}
                                    className="inline-flex items-center px-4 py-2 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-black shadow-sm hover:shadow-lg transition-all duration-200"
                                >
                                    <span className="text-sm font-medium">Lire l'article</span>
                                    <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                        ))}
                    </div>
                ) : (
                    <EmptyState
                        icon={
                            <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        }
                        title="Aucun article publié"
                        description="Il n'y a pas encore d'articles publiés. Revenez bientôt pour découvrir nos dernières actualités et conseils en entrepreneuriat."
                    />
                )}
                
                {/* Bottom CTA */}
                {articles.length > 0 && (
                    <div className="mt-16 text-center">
                        <Link 
                            href="/articles"
                            className="inline-flex items-center px-8 py-4 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-black shadow-sm hover:shadow-lg transition-all duration-200"
                        >
                            <span>Voir tous les articles</span>
                            <svg className="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>
                    </div>
                )}
            </div>
        </section>
    );
}