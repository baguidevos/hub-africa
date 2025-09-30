export default function CTA() {
    return (
        <section className="py-24 px-6 lg:px-16 relative bg-white">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>
            
            {/* Content */}
            <div className="max-w-7xl mx-auto relative z-10">
                <div className="flex flex-col lg:flex-row items-center justify-between gap-12">
                    {/* Left side - Text content */}
                    <div className="lg:w-2/3 text-center lg:text-left">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                            Prêt à transformer votre idée ?
                        </span>
                        <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                            Découvrez la <span className="text-lime-600">méthode Koworkers</span>
                        </h2>
                        <p className="text-xl text-gray-600 mb-8 max-w-2xl mx-auto lg:mx-0">
                            Plus de 50 entrepreneurs ont déjà transformé leurs idées en projets rentables. 
                            Rejoignez notre communauté et donnez vie à votre vision entrepreneuriale.
                        </p>
                        
                        {/* Stats */}
                        <div className="flex flex-wrap justify-center lg:justify-start gap-8 mb-8">
                            <div className="text-center">
                                <div className="text-3xl font-bold text-gray-900">50+</div>
                                <div className="text-lime-600 text-sm font-medium">Projets</div>
                            </div>
                            <div className="text-center">
                                <div className="text-3xl font-bold text-gray-900">95%</div>
                                <div className="text-lime-600 text-sm font-medium">Satisfaction</div>
                            </div>
                            <div className="text-center">
                                <div className="text-3xl font-bold text-gray-900">12</div>
                                <div className="text-lime-600 text-sm font-medium">Mois</div>
                            </div>
                        </div>
                    </div>
                    
                    {/* Right side - CTA card */}
                    <div className="lg:w-1/3 w-full max-w-md">
                        <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                            <h3 className="text-xl font-poppins-bold text-gray-900 mb-4">Prêt à transformer votre idée ?</h3>
                            <p className="text-gray-600 mb-6 leading-relaxed">
                                Prenez rendez-vous avec nos experts et découvrez comment structurer votre projet.
                            </p>
                            <a href="/account-type-selection" className="w-full group/btn flex items-center justify-center px-6 py-3 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg transition-all duration-200">
                                <span className="text-sm font-medium text-gray-700 group-hover/btn:text-black">Rejoindre la communauté</span>
                                <svg className="w-4 h-4 ml-2 text-gray-400 group-hover/btn:text-black group-hover/btn:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}

