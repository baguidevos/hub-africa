import React from 'react';
import { Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import SimpleAnimate from '../components/SimpleAnimate';

export default function AccountTypeSelection() {
    const accountTypes = [
        {
            id: 'entrepreneur',
            title: 'Entrepreneur',
            description: 'Vous avez une idée innovante et souhaitez la transformer en projet viable ? Rejoignez notre communauté d\'entrepreneurs.',
            icon: (
                <svg className="w-12 h-12 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            ),
            features: [
                'Accompagnement personnalisé',
                'Accès aux ressources',
                'Réseau d\'entrepreneurs',
                'Formations spécialisées'
            ],
            loginPath: '/entrepreneur/login',
            registerPath: '/entrepreneur/register'
        },
        {
            id: 'saes',
            title: 'SAE',
            description: 'Structure d\'Accompagnement à l\'Entrepreneuriat, participez à l\'écosystème entrepreneurial et accompagnez les projets.',
            icon: (
                <svg className="w-12 h-12 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            ),
            features: [
                'Gestion des projets',
                'Outils d\'accompagnement',
                'Tableau de bord complet',
                'Rapports et analyses'
            ],
            loginPath: '/saes/login',
            registerPath: '/saes/register'
        },
        {
            id: 'coachs',
            title: 'Coach',
            description: 'Expert en entrepreneuriat, partagez votre expertise et accompagnez les entrepreneurs dans leur parcours de création.',
            icon: (
                <svg className="w-12 h-12 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                </svg>
            ),
            features: [
                'Mentorat personnalisé',
                'Outils de coaching',
                'Suivi des entrepreneurs',
                'Certification professionnelle'
            ],
            loginPath: '/coach/login',
            registerPath: '/coach/register'
        }
    ];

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
                    {/* Section Header */}
                    <div className="text-center mb-16">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                            Rejoignez notre communauté
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-jakarta-bold text-gray-900 mb-6">
                            <span className="font-bold">Choisissez votre</span> <span className="text-lime-600">profil</span>
                        </h1>
                        <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                            Sélectionnez le type de compte qui correspond le mieux à votre rôle dans l'écosystème entrepreneurial.
                        </p>
                    </div>

                    {/* Account Types Grid */}
                    <div className="grid md:grid-cols-3 gap-8 mb-16">
                        {accountTypes.map((type, index) => (
                            <SimpleAnimate key={type.id} delay={index * 100}>
                                <div className="bg-white shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 p-8 text-center">
                                    {/* Icon */}
                                    <div className="flex justify-center mb-6">
                                        <div className="w-20 h-20 bg-lime-400/10 flex items-center justify-center">
                                            {type.icon}
                                        </div>
                                    </div>

                                    {/* Title */}
                                    <h3 className="text-2xl font-jakarta-bold text-gray-900 mb-4">
                                        {type.title}
                                    </h3>

                                    {/* Description */}
                                    <p className="text-gray-600 mb-6 leading-relaxed">
                                        {type.description}
                                    </p>

                                    {/* Features */}
                                    <ul className="text-sm text-gray-500 mb-8 space-y-2">
                                        {type.features.map((feature, featureIndex) => (
                                            <li key={featureIndex} className="flex items-center justify-center">
                                                <svg className="w-4 h-4 text-lime-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                                                </svg>
                                                {feature}
                                            </li>
                                        ))}
                                    </ul>

                                    {/* Action Buttons */}
                                    <div className="space-y-3">
                                        <a 
                                            href={type.registerPath}
                                            className="w-full inline-flex items-center justify-center px-6 py-3 bg-lime-400 hover:bg-lime-600 text-black shadow-sm hover:shadow-lg transition-all duration-200"
                                        >
                                            <span className="font-medium">Rejoindre</span>
                                            <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </a>
                                        
                                        <a 
                                            href={type.loginPath}
                                            className="w-full inline-flex items-center justify-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                                        >
                                            <span className="font-medium">Se connecter</span>
                                            <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </SimpleAnimate>
                        ))}
                    </div>

                    {/* Bottom Info */}
                    <div className="text-center">
                        <div className="bg-white shadow-sm p-8 max-w-2xl mx-auto">
                            <h3 className="text-xl font-jakarta-bold text-gray-900 mb-4">
                                Besoin d'aide pour choisir ?
                            </h3>
                            <p className="text-gray-600 mb-6">
                                Chaque profil offre des fonctionnalités adaptées à votre rôle dans l'écosystème entrepreneurial. 
                                N'hésitez pas à nous contacter si vous avez des questions.
                            </p>
                            <a 
                                href="/contact"
                                className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                            >
                                <span className="font-medium">Nous contacter</span>
                                <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            
            <Footer />
        </div>
    );
}

