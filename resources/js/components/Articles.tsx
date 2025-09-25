import React, { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import SimpleAnimate from './SimpleAnimate';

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
                // Fallback vers des articles par défaut si l'API échoue
                setArticles([
                    {
                        id: 1,
                        title: "L'entrepreneuriat en 2025 : innover, collaborer et mutualiser pour réussir",
                        description: "Découvrez les tendances de l'entrepreneuriat moderne et les stratégies pour réussir dans un environnement collaboratif.",
                        image: "https://d2fl3xywvvllvq.cloudfront.net/wp-content/uploads/2022/01/Cover.jpg",
                        category: "Entrepreneuriat",
                        author: "Équipe Koworkers",
                        created_at: "12-04-2025",
                        slug: "entrepreneuriat-2025"
                    },
                    {
                        id: 2,
                        title: "Les nouvelles formes de collaboration dans l'écosystème entrepreneurial",
                        description: "Exploration des nouvelles méthodes de travail collaboratif qui transforment l'entrepreneuriat moderne.",
                        image: "https://cdn.edi-static.fr/image/upload/c_scale,dpr_auto,f_auto,q_auto,w_auto/c_limit,w_auto/v1/Img/BREVE/2025/1/465853/entrepreneuriat-impact-sattendre-2025-F.jpg",
                        category: "Innovation",
                        author: "Équipe Koworkers",
                        created_at: "12-04-2025",
                        slug: "collaboration-entrepreneuriat"
                    },
                    {
                        id: 3,
                        title: "Comment structurer son projet entrepreneurial dès le début",
                        description: "Les étapes essentielles pour transformer une idée en projet viable et durable.",
                        image: "https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80",
                        category: "Conseils",
                        author: "Équipe Koworkers",
                        created_at: "10-04-2025",
                        slug: "structurer-projet-entrepreneurial"
                    }
                ]);
            } finally {
                setLoading(false);
            }
        };

        fetchArticles();
    }, []);

    if (loading) {
        return (
            <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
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
        <section className="py-24 px-6 lg:px-16 relative bg-gray-50">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section Title */}
                <h2 className="text-4xl font-poppins-bold text-gray-900 mb-16 text-center">ACTUALITÉS</h2>

                {/* Articles Grid */}
                <div className="grid md:grid-cols-3 gap-8">
                    {articles.map((article) => (
                        <SimpleAnimate key={article.id}>
                            <div className="bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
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
                                    <p className="text-sm text-gray-600 leading-relaxed mb-4">
                                        {article.description}
                                    </p>
                                    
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
                        </SimpleAnimate>
                    ))}
                </div>
                
                {/* Bottom CTA */}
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
            </div>
        </section>
    );
}