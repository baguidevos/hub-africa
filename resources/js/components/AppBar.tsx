import React, { useState, useEffect } from 'react';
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
    backText = "Retour"
}: AppBarProps) {
    const { url } = usePage();
    const isHomePage = url === '/';
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
    const [isScrolled, setIsScrolled] = useState(false);

    useEffect(() => {
        const handleScroll = () => {
            const scrollPosition = window.scrollY;
            setIsScrolled(scrollPosition > 20);
        };

        window.addEventListener('scroll', handleScroll);
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    const handleScrollToSection = (sectionId: string) => {
        const element = document.getElementById(sectionId);
        if (element) {
            element.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
        setIsMobileMenuOpen(false); // Fermer le menu mobile après clic
    };

    const toggleMobileMenu = () => {
        setIsMobileMenuOpen(!isMobileMenuOpen);
    };
    return (
        <header className={`fixed top-0 left-0 right-0 z-50 transition-all duration-300 ${isScrolled
            ? 'bg-white shadow-md'
            : 'bg-white/95 backdrop-blur-sm border-b border-gray-200'
            }`}>
            <div className="max-w-7xl mx-auto px-6 lg:px-12">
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
                            <Link href="/" className="w-32 h-32 rounded-lg overflow-hidden flex items-center justify-center hover:opacity-80 transition-opacity">
                                <img
                                    src="/images/koworkers.png"
                                    alt="Hub-Africa Logo"
                                    className="w-full h-full object-contain"
                                />
                            </Link>
                        </div>
                    </div>

                    {/* Navigation */}
                    <nav className="hidden md:flex items-center space-x-8">
                        {isHomePage ? (
                            <>
                                <Link
                                    href="/programmes"
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    Programmes
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>

                                <button
                                    onClick={() => handleScrollToSection('events')}
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    Événements
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </button>

                                <button
                                    onClick={() => handleScrollToSection('projects')}
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    Projets
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </button>
                                <button
                                    onClick={() => handleScrollToSection('structures')}
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    SAEs
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </button>
                                <button
                                    onClick={() => handleScrollToSection('contact')}
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    Contact
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </button>
                                <button
                                    onClick={() => handleScrollToSection('faq')}
                                    className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group"
                                >
                                    FAQ
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </button>
                            </>
                        ) : (
                            <>
                                <Link href="/programmes" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    Programmes
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>

                                <Link href="/#events" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    Événements
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>

                                <Link href="/#projects" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    Projets
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>
                                <Link href="/#structures" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    SAEs
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>
                                <Link href="/#contact" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    Contact
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>
                                <Link href="/faq" className="relative text-gray-700 hover:text-brand-secondary transition-colors duration-200 font-medium group">
                                    FAQ
                                    <span className="absolute bottom-0 left-0 w-0 h-0.5 bg-brand-primary group-hover:w-full transition-all duration-300"></span>
                                </Link>
                            </>
                        )}
                    </nav>

                    {/* CTA Buttons et Menu Mobile */}
                    <div className="flex items-center space-x-4">
                        {/* CTA Button - Desktop */}
                        <Link
                            href="/account-type-selection"
                            className="hidden md:flex items-center gap-2 px-6 py-2.5 bg-brand-primary text-black font-bold rounded-xl hover:bg-brand-primary/90 shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105"
                        >
                            Rejoindre
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </Link>

                        {/* Menu Mobile Button */}
                        <button
                            onClick={toggleMobileMenu}
                            className="md:hidden p-2 text-gray-600 hover:text-gray-900 transition-all duration-200 hover:scale-110"
                        >
                            <svg className="w-6 h-6 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                {isMobileMenuOpen ? (
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M6 18L18 6M6 6l12 12" />
                                ) : (
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M4 6h16M4 12h16M4 18h16" />
                                )}
                            </svg>
                        </button>
                    </div>
                </div>

                {/* Menu Mobile */}
                {isMobileMenuOpen && (
                    <div className="md:hidden bg-white border-t border-gray-200 shadow-lg animate-in slide-in-from-top-2 duration-300">
                        <div className="px-6 py-4 space-y-4">
                            {/* Navigation Mobile */}
                            <nav className="space-y-3">
                                {isHomePage ? (
                                    <>
                                        <Link
                                            href="/programmes"
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 font-medium transition-all duration-200 py-2 hover:translate-x-1"
                                            onClick={() => setIsMobileMenuOpen(false)}
                                        >
                                            Programmes
                                        </Link>

                                        <button
                                            onClick={() => handleScrollToSection('events')}
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1"
                                        >
                                            Événements
                                        </button>

                                        <button
                                            onClick={() => handleScrollToSection('projects')}
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1"
                                        >
                                            Projets
                                        </button>
                                        <button
                                            onClick={() => handleScrollToSection('structures')}
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1"
                                        >
                                            SAEs
                                        </button>
                                        <button
                                            onClick={() => handleScrollToSection('contact')}
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1"
                                        >
                                            Contact
                                        </button>
                                        <Link
                                            href="/faq"
                                            className="block w-full text-left text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1"
                                            onClick={() => setIsMobileMenuOpen(false)}
                                        >
                                            FAQ
                                        </Link>
                                    </>
                                ) : (
                                    <>
                                        <Link 
                                            href="/programmes" 
                                            className="block text-gray-600 hover:text-gray-900 font-medium transition-all duration-200 py-2 hover:translate-x-1"
                                            onClick={() => setIsMobileMenuOpen(false)}
                                        >
                                            Programmes
                                        </Link>
                                        <Link href="/#events" className="block text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1">Événements</Link>
                                        <Link href="/#projects" className="block text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1">Projets</Link>
                                        <Link href="/#structures" className="block text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1">SAEs</Link>
                                        <Link href="/#contact" className="block text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1">Contact</Link>
                                        <Link href="/faq" className="block text-gray-600 hover:text-gray-900 transition-all duration-200 py-2 hover:translate-x-1">FAQ</Link>
                                    </>
                                )}
                            </nav>

                            {/* CTA Button Mobile */}
                            <div className="pt-4 border-t border-gray-200">
                                <Link
                                    href="/account-type-selection"
                                    className="flex items-center justify-center gap-2 w-full px-6 py-3 bg-brand-primary text-black font-bold rounded-xl hover:bg-brand-primary/90 shadow-md hover:shadow-lg transition-all duration-300"
                                    onClick={() => setIsMobileMenuOpen(false)}
                                >
                                    Rejoindre
                                    <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                    </div>
                )}
            </div>
        </header>
    );
}
