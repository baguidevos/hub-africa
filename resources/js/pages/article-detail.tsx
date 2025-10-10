import React from 'react';
import { Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

interface ArticleDetailData {
    id: number;
    title: string;
    content: string;
    excerpt: string;
    image: string;
    category: string;
    author: string;
    created_at: string | null;
    updated_at: string | null;
    slug: string;
}

interface ArticleDetailPageProps {
    article: ArticleDetailData;
}

export default function ArticleDetailPage({ article }: ArticleDetailPageProps) {
    if (!article) {
        return (
            <div className="min-h-screen bg-white font-jakarta-sans">
                <AppBar />
                <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                    <div className="max-w-4xl mx-auto text-center">
                        <div className="bg-white shadow-sm p-8">
                            <h2 className="text-2xl font-jakarta-bold text-gray-900 mb-4">Article non trouvé</h2>
                            <p className="text-gray-600 mb-6">L'article que vous recherchez n'existe pas ou a été supprimé.</p>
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
                
                <div className="max-w-4xl mx-auto relative z-10">
                    {/* Article Header */}
                    <div className="text-center mb-12">
                        {/* Category Badge */}
                        <div className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-6">
                            {article.category}
                        </div>
                        
                        {/* Title */}
                        <h1 className="text-4xl lg:text-5xl font-jakarta-bold text-gray-900 mb-6 leading-tight">
                            {article.title}
                        </h1>
                        
                        {/* Meta Information */}
                        <div className="flex flex-col sm:flex-row items-center justify-center gap-4 text-gray-600 mb-8">
                            <div className="flex items-center">
                                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                </svg>
                                <span className="font-medium">{article.author}</span>
                            </div>
                            <div className="flex items-center">
                                <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                </svg>
                                <span>{article.created_at}</span>
                            </div>
                        </div>
                    </div>

                    {/* Featured Image */}
                    <div className="mb-12">
                        <div className="w-full h-96 lg:h-[500px] bg-white shadow-sm overflow-hidden">
                            <img 
                                src={article.image} 
                                alt={article.title}
                                className="w-full h-full object-cover"
                            />
                        </div>
                    </div>
                </div>
            </section>

            {/* Article Content */}
            <section className="py-12 px-6 lg:px-16 relative bg-gray-50">
                <div className="max-w-4xl mx-auto relative z-10">
                    <div className="bg-white shadow-sm p-8 lg:p-12">
                        {/* Article Content */}
                        <div className="prose prose-lg max-w-none">
                            <div 
                                className="text-gray-700 leading-relaxed"
                                dangerouslySetInnerHTML={{ __html: article.content }}
                            />
                        </div>
                        
                        {/* Article Footer */}
                        <div className="mt-12 pt-8 border-t border-gray-200">
                            <div className="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div className="flex items-center text-gray-600">
                                    <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                    </svg>
                                    <span>Par <strong>{article.author}</strong></span>
                                </div>
                                
                                <div className="flex items-center gap-4">
                                    <Link 
                                        href="/"
                                        className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                                    >
                                        <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                        </svg>
                                        Retour aux articles
                                    </Link>
                                    
                                    <button className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200">
                                        <svg className="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                        </svg>
                                        Partager
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <Footer />
        </div>
    );
}

