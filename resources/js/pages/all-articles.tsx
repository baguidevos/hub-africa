import React, { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import SimpleAnimate from '../components/SimpleAnimate';
import EmptyState from '../components/ui/EmptyState';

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

interface AllArticlesProps {
    articles: Article[];
}

export default function AllArticles({ articles: initialArticles }: AllArticlesProps) {
    const [articles, setArticles] = useState<Article[]>(initialArticles);
    const [loading, setLoading] = useState(!initialArticles || initialArticles.length === 0);
    const [error, setError] = useState<string | null>(null);
    const [activeFilter, setActiveFilter] = useState('Tous');

    useEffect(() => {
        if (!initialArticles || initialArticles.length === 0) {
            const fetchArticles = async () => {
                try {
                    const response = await fetch('/api/articles');
                    const data = await response.json();
                    setArticles(data);
                } catch (error) {
                    console.error('Erreur lors du chargement des articles:', error);
                    setError('Erreur lors du chargement des articles');
                } finally {
                    setLoading(false);
                }
            };

            fetchArticles();
        }
    }, [initialArticles]);

    if (loading) {
        return (
            <div className="min-h-screen bg-white font-jakarta-sans">
                <AppBar />
                <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-7xl mx-auto relative z-10">
                        <div className="text-center mb-16">
                            <div className="h-8 bg-gray-300 rounded mb-4 mx-auto w-96 animate-pulse"></div>
                            <div className="h-4 bg-gray-300 rounded mb-12 mx-auto w-64 animate-pulse"></div>
                        </div>
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {[1, 2, 3, 4, 5, 6].map((i) => (
                                <div key={i} className="bg-white shadow-sm overflow-hidden animate-pulse">
                                    <div className="h-48 bg-gray-300"></div>
                                    <div className="p-6">
                                        <div className="h-4 bg-gray-300 mb-3"></div>
                                        <div className="h-6 bg-gray-300 mb-4"></div>
                                        <div className="h-4 bg-gray-300"></div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    if (error) {
        return (
            <div className="min-h-screen bg-white font-jakarta-sans">
                <AppBar />
                <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-4xl mx-auto text-center">
                        <div className="bg-white shadow-sm p-8">
                            <h2 className="text-2xl font-jakarta-bold text-gray-900 mb-4">Erreur</h2>
                            <p className="text-gray-600 mb-6">{error}</p>
                            <Link 
                                href="/" 
                                className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                            >
                                Retour à l'accueil
                            </Link>
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    // Extraire toutes les catégories uniques pour les filtres
    const categories = ['Tous', ...Array.from(new Set(articles.map(a => a.category)))];
    
    // Filtrer les articles selon le filtre actif
    const filteredArticles = activeFilter === 'Tous' 
        ? articles 
        : articles.filter(article => article.category === activeFilter);

    return (
        <div className="min-h-screen bg-white font-jakarta-sans">
            <AppBar />
            
            {/* Hero Section */}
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
                            Blog
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-jakarta-bold text-gray-900 mb-6">
                            Tous nos <span className="text-lime-600">articles</span>
                        </h1>
                        <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                            Découvrez nos derniers articles sur l'entrepreneuriat, l'innovation et l'accompagnement de projets.
                        </p>
                    </div>

                    {/* Filter tabs */}
                    <div className="flex flex-wrap justify-center gap-2 mb-16">
                        {categories.map((category) => (
                            <button 
                                key={category}
                                onClick={() => setActiveFilter(category)}
                                className={`px-6 py-2.5 text-sm font-medium shadow-sm transition-all ${
                                    activeFilter === category
                                        ? 'bg-lime-400 text-white shadow-lg'
                                        : 'bg-white text-gray-600 hover:bg-lime-400 hover:text-white hover:shadow-lg'
                                }`}
                            >
                                {category}
                            </button>
                        ))}
                    </div>

                    {/* Articles grid */}
                    {filteredArticles.length > 0 ? (
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {filteredArticles.map((article) => (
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
                                        <h3 className="text-lg font-jakarta-bold text-gray-900 mb-3 leading-tight hover:text-lime-600 transition-colors">
                                            {article.title}
                                        </h3>
                                        
                                        {/* Article Description */}
                                        <p className="text-sm text-gray-600 leading-relaxed mb-4">
                                            {article.description}
                                        </p>
                                        
                                        {/* Read More Button */}
                                        <Link 
                                            href={`/article/${article.slug}`}
                                            className="inline-flex items-center px-4 py-2 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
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
                    ) : (
                        <EmptyState
                            icon={
                                <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                </svg>
                            }
                            title="Aucun article publié"
                            description={`Il n'y a pas encore d'articles ${activeFilter !== 'Tous' ? `dans la catégorie "${activeFilter}"` : 'publiés'}. Revenez bientôt pour découvrir nos dernières actualités et conseils en entrepreneuriat.`}
                        />
                    )}

                    {/* Results count */}
                    <div className="mt-16 text-center">
                        <p className="text-gray-600">
                            {filteredArticles.length} article{filteredArticles.length > 1 ? 's' : ''} 
                            {activeFilter !== 'Tous' && ` dans la catégorie "${activeFilter}"`}
                        </p>
                    </div>
                </div>
            </section>
            
            <Footer />
        </div>
    );
}

