import React from 'react';

export default function Mission() {
    return (
        <section className="py-24 px-6 lg:px-16 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
            {/* Background decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-20 left-10 w-32 h-32 rounded-full opacity-5" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute top-40 right-20 w-24 h-24 rounded-full opacity-5" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-20 left-1/4 w-40 h-40 rounded-full opacity-5" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-40 right-1/3 w-28 h-28 rounded-full opacity-5" style={{ backgroundColor: '#F8B81D' }}></div>
                        </div>

            <div className="max-w-7xl mx-auto relative z-10">
                {/* Header Section */}
                <div className="text-center mb-16">
                    <div className="inline-flex items-center px-4 py-2 bg-white rounded-full shadow-sm border border-gray-200/50 mb-6">
                        <div className="w-2 h-2 rounded-full mr-3" style={{ backgroundColor: '#F8B81D' }}></div>
                        <span className="text-sm font-medium text-gray-700">Notre Mission</span>
                    </div>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Transformer l'<span style={{ color: '#F8B81D' }}>écosystème</span> entrepreneurial
                            </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                        Nous créons des ponts entre les acteurs de l'entrepreneuriat pour bâtir un réseau dynamique d'innovation au Togo.
                    </p>
                </div>

                {/* Main Content Grid */}
                <div className="grid lg:grid-cols-2 gap-12 items-center">
                    {/* Left Side - Mission Statement */}
                    <div className="space-y-8">
                        <div className="bg-white p-8 shadow-lg border border-gray-200/50">
                                <div className="flex items-start space-x-4">
                                <div className="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style={{ backgroundColor: '#F8B81D' }}>
                                    <svg className="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                    <h3 className="text-xl font-bold text-gray-900 mb-3">Notre Mission</h3>
                                    <p className="text-gray-700 leading-relaxed">
                                        Renforcer les <span className="font-semibold" style={{ color: '#F8B81D' }}>écosystèmes entrepreneuriaux</span> et améliorer l'accès aux <span className="font-semibold" style={{ color: '#F8B81D' }}>Services de Développement d'Entreprise</span> pour les entreprises en phase de démarrage dirigées par des Femmes et des Jeunes.
                                        </p>
                                    </div>
                                </div>
                            </div>

                        <div className="bg-white p-8 shadow-lg border border-gray-200/50">
                                <div className="flex items-start space-x-4">
                                <div className="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style={{ backgroundColor: '#F8B81D' }}>
                                    <svg className="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                    <h3 className="text-xl font-bold text-gray-900 mb-3">Notre Vision</h3>
                                    <p className="text-gray-700 leading-relaxed">
                                        Partager les connaissances sur le développement de l'entrepreneuriat en Afrique et créer un hub de ressources accessible à tous les acteurs de l'écosystème.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Right Side - Visual Elements */}
                    <div className="relative">
                        {/* Main Card */}
                        <div className="bg-white p-8 shadow-xl border border-gray-200/50 relative z-10">
                            <div className="text-center mb-6">
                                <div className="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4" style={{ backgroundColor: '#F8B81D' }}>
                                    <svg className="w-8 h-8 text-black" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                    </svg>
                                </div>
                                <h3 className="text-2xl font-bold text-gray-900 mb-4">Hub de Connaissances</h3>
                                        <p className="text-gray-600 leading-relaxed">
                                    Améliorer l'efficacité et la durabilité des écosystèmes entrepreneuriaux en fournissant un accès aux leçons apprises, aux meilleures pratiques et aux ressources.
                                        </p>
                                    </div>

                            {/* Stats */}
                            <div className="grid grid-cols-2 gap-4 mb-6">
                                <div className="text-center p-4 bg-gray-50">
                                    <div className="text-2xl font-bold mb-1" style={{ color: '#F8B81D' }}>50+</div>
                                    <div className="text-sm text-gray-600">Projets accompagnés</div>
                                </div>
                                <div className="text-center p-4 bg-gray-50">
                                    <div className="text-2xl font-bold mb-1" style={{ color: '#F8B81D' }}>15</div>
                                    <div className="text-sm text-gray-600">Outils disponibles</div>
                                </div>
                            </div>

                            {/* CTA Button */}
                                <a 
                                    href="#structures"
                                className="w-full group flex items-center justify-center px-6 py-3 text-black font-semibold transition-all duration-200 hover:shadow-lg"
                                style={{ backgroundColor: '#F8B81D' }}
                                onMouseEnter={(e) => e.target.style.backgroundColor = '#E6A500'}
                                onMouseLeave={(e) => e.target.style.backgroundColor = '#F8B81D'}
                                >
                                <span className="mr-2">Découvrir les SAEs</span>
                                <svg className="w-5 h-5 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                            </a>
                        </div>

                        {/* Floating Elements */}
                        <div className="absolute -top-4 -right-4 w-8 h-8 rounded-full opacity-60" style={{ backgroundColor: '#F8B81D' }}></div>
                        <div className="absolute -bottom-4 -left-4 w-6 h-6 rounded-full opacity-40" style={{ backgroundColor: '#F8B81D' }}></div>
                    </div>
                </div>

                {/* Bottom Section - Key Values */}
                <div className="mt-20">
                    <div className="grid md:grid-cols-3 gap-8">
                        <div className="text-center p-6 bg-white shadow-sm border border-gray-200/50">
                            <div className="w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4" style={{ backgroundColor: '#F8B81D' }}>
                                <svg className="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                            </div>
                            <h4 className="text-lg font-semibold text-gray-900 mb-2">Innovation</h4>
                            <p className="text-gray-600 text-sm">Encourager la créativité et l'innovation dans l'entrepreneuriat</p>
                        </div>
                        <div className="text-center p-6 bg-white shadow-sm border border-gray-200/50">
                            <div className="w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4" style={{ backgroundColor: '#F8B81D' }}>
                                <svg className="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zm4 18v-6h2.5l-2.54-7.63A1.5 1.5 0 0 0 18.54 8H16c-.8 0-1.54.5-1.85 1.26L12 15.5h2.5L14 20h6z"/>
                                </svg>
                            </div>
                            <h4 className="text-lg font-semibold text-gray-900 mb-2">Collaboration</h4>
                            <p className="text-gray-600 text-sm">Favoriser la collaboration entre tous les acteurs</p>
                        </div>
                        <div className="text-center p-6 bg-white shadow-sm border border-gray-200/50">
                            <div className="w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4" style={{ backgroundColor: '#F8B81D' }}>
                                <svg className="w-6 h-6 text-black" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            </div>
                            <h4 className="text-lg font-semibold text-gray-900 mb-2">Excellence</h4>
                            <p className="text-gray-600 text-sm">Maintenir les plus hauts standards de qualité</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}