import React from 'react';
import { Link } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';

interface AppBarProps {
    showBackButton?: boolean;
    backHref?: string;
    backText?: string;
}

export default function AppBar({ 
    showBackButton = false, 
    backHref = "/", 
    backText = "Retour à l'accueil" 
}: AppBarProps) {
    const { url } = usePage();
    const isHomePage = url === '/';

    const handleScrollToSection = (sectionId: string) => {
        const element = document.getElementById(sectionId);
        if (element) {
            element.scrollIntoView({ 
                behavior: 'smooth',
                block: 'start'
            });
        }
    };
    return (
        <header className="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
            <div className="max-w-7xl mx-auto px-6 lg:px-8">
                <div className="flex items-center justify-between h-16">
                    {/* Logo et bouton retour */}
                    <div className="flex items-center">
                        {showBackButton && (
                            <Link 
                                href={backHref} 
                                className="inline-flex items-center text-gray-600 hover:text-office-red-2 transition-colors mr-6"
                            >
                                <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                {backText}
                            </Link>
                        )}
                        
                        <div className="flex items-center space-x-2">
                            <button onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })} 
                                className="w-32 h-32 rounded-lg overflow-hidden flex items-center justify-center"
                            >
                                <img 
                                    src="/images/koworkers.png" 
                                    alt="Koworkers Logo" 
                                    className="w-full h-full object-contain"
                                />
                            </button>
                        </div>
                    </div>

                    {/* Navigation */}
                    <nav className="hidden md:flex items-center space-x-8">
                        {isHomePage ? (
                            <>
                                <button 
                                    onClick={() => handleScrollToSection('events')}
                                            className="text-gray-600 hover:text-office-red-2 transition-colors duration-200"
                                >
                                    Événements
                                </button>
                                <button 
                                    onClick={() => handleScrollToSection('tools')}
                                            className="text-gray-600 hover:text-office-red-2 transition-colors duration-200"
                                >
                                    Outils
                                </button>
                                <button 
                                    onClick={() => handleScrollToSection('projects')}
                                            className="text-gray-600 hover:text-office-red-2 transition-colors duration-200"
                                >
                                    Projets
                                </button>
                                <button 
                                    onClick={() => handleScrollToSection('structures')}
                                            className="text-gray-600 hover:text-office-red-2 transition-colors duration-200"
                                >
                                    SAEs
                                </button>
                                <button 
                                    onClick={() => handleScrollToSection('contact')}
                                            className="text-gray-600 hover:text-office-red-2 transition-colors duration-200"
                                >
                                    Contact
                                </button>
                            </>
                        ) : (
                            <>
                                <Link href="/#events" className="text-gray-600 hover:text-office-red-2 transition-colors duration-200">Événements</Link>
                                <Link href="/#tools" className="text-gray-600 hover:text-office-red-2 transition-colors duration-200">Outils</Link>
                                <Link href="/#projects" className="text-gray-600 hover:text-office-red-2 transition-colors duration-200">Projets</Link>
                                <Link href="/#structures" className="text-gray-600 hover:text-office-red-2 transition-colors duration-200">SAEs</Link>
                                <Link href="/#contact" className="text-gray-600 hover:text-office-red-2 transition-colors duration-200">Contact</Link>
                            </>
                        )}
                    </nav>

                    {/* CTA Buttons */}
                    <div className="flex items-center">
                        <Link 
                            href="/account-type-selection"
                            className="px-4 py-2 bg-lime-400 hover:bg-lime-600 text-black shadow-sm hover:shadow-lg transition-all duration-200 font-medium"
                        >
                            REJOINDRE
                        </Link>
                    </div>
                </div>
            </div>
        </header>
    );
}
