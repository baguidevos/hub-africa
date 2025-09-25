import SimpleAnimate from './SimpleAnimate';

export default function Mission() {
    return (
        <section className="py-24 px-6 lg:px-16 bg-white">
            <div className="max-w-7xl mx-auto">
                <div className="grid lg:grid-cols-2 gap-16 items-center">
                    {/* Left Column - Image */}
                    <SimpleAnimate>
                        <div className="relative">
                            <img 
                                src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                alt="Étudiante travaillant sur un projet entrepreneurial" 
                                className="w-full h-[600px] object-cover"
                            />
                        </div>
                    </SimpleAnimate>

                    {/* Right Column - Content */}
                    <SimpleAnimate>
                        <div className="space-y-8">
                            {/* Main Heading */}
                            <h2 className="text-3xl lg:text-4xl font-poppins-bold text-gray-900 leading-tight">
                                Chez IYBA SEED, nous encourageons le développement de deux compétences clés pour comprendre, maîtriser et conduire l'innovation :
                            </h2>
                            
                            {/* Technology Section */}
                            <div className="space-y-4">
                                <div className="flex items-start space-x-4">
                                    {/* Technology Icon */}
                                    <div className="flex-shrink-0 w-12 h-12 bg-lime-600 flex items-center justify-center">
                                        <svg className="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clipRule="evenodd" />
                                            <path d="M2 2a1 1 0 011-1h14a1 1 0 011 1v16a1 1 0 01-1 1H3a1 1 0 01-1-1V2zm2 1v14h12V3H4z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 className="text-xl font-poppins-bold text-gray-900 mb-2">
                                            LA TECHNOLOGIE
                                        </h3>
                                        <p className="text-gray-600 leading-relaxed">
                                            Afin de savoir comment naviguer à travers les avancées rapides qui façonnent le fonctionnement du monde professionnel, et pour que les entrepreneurs acquièrent la capacité de se déplacer à la vitesse de l'opportunité.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {/* Human Section */}
                            <div className="space-y-4">
                                <div className="flex items-start space-x-4">
                                    {/* Human Icon */}
                                    <div className="flex-shrink-0 w-12 h-12 bg-lime-600 flex items-center justify-center">
                                        <svg className="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                            <path d="M8 12a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2zm-2-4a1 1 0 100-2 1 1 0 000 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 className="text-xl font-poppins-bold text-gray-900 mb-2">
                                            L'HUMAIN
                                        </h3>
                                        <p className="text-gray-600 leading-relaxed">
                                            Afin de ne pas perdre l'essentiel et de promouvoir l'intégrité, la diversité, la curiosité, l'imagination et une forte volonté de contribuer à la société : des valeurs qui peuvent rendre possible l'amélioration de l'Humanité.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {/* CTA Button */}
                            <div className="pt-4">
                                <a 
                                    href="#structures"
                                    className="group inline-flex items-center px-8 py-4 bg-lime-600 hover:bg-lime-700 text-white font-semibold uppercase tracking-wide transition-all duration-200 transform hover:-translate-y-0.5"
                                >
                                    <svg className="w-5 h-5 mr-3 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                    Découvrez notre mission
                                </a>
                            </div>
                        </div>
                    </SimpleAnimate>
                </div>
            </div>
        </section>
    );
}