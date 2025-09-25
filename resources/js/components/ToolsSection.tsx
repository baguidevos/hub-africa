import SimpleAnimate from './SimpleAnimate';

export default function ToolsSection() {
    const tools = [
        {
            id: 1,
            title: "Guide pratique",
            description: "Accédez à des supports détaillés pour structurer vos projets entrepreneuriaux.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 6.253v13m0-13C10.832 5.477 9.206 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.794 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.794 5 16.5 5c1.706 0 3.332.477 4.5 1.253v13C19.832 18.477 18.206 18 16.5 18c-1.706 0-3.332.477-4.5 1.253"></path>
                </svg>
            ),
            resources: "12 guides",
        },
        {
            id: 2,
            title: "Tutos vidéo",
            description: "Apprenez pas à pas avec des experts reconnus dans leur domaine.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
            ),
            resources: "24 vidéos",
        },
        {
            id: 3,
            title: "Outils interactifs",
            description: "Testez vos idées avec nos simulateurs et modèles personnalisables.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            ),
            resources: "8 outils",
        },
        {
            id: 4,
            title: "Modèles financiers",
            description: "Créez des prévisions financières solides pour votre projet.",
            icon: (
                <svg className="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            ),
            resources: "5 templates",
        },
    ];

    return (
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
                        Ressources exclusives
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                        Accédez à nos <span className="text-lime-600">outils innovants</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Explorez notre collection d'outils spécialement conçus pour vous aider à développer, 
                        valider et faire croître votre projet entrepreneurial.
                    </p>
                </div>

                {/* Tools grid */}
                <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    {tools.map((tool, index) => (
                        <SimpleAnimate key={tool.id}>
                            <div className="group bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                {/* Tool content */}
                                <div className="p-6">
                                    {/* Icon with background */}
                                    <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                                        {tool.icon}
                                    </div>
                                    
                                    <h3 className="text-lg font-poppins-bold text-gray-900 mb-3 group-hover:text-white transition-colors">{tool.title}</h3>
                                    <p className="text-sm text-gray-600 mb-6 line-clamp-3 leading-relaxed">{tool.description}</p>
                                    
                                    {/* Resources count and action button */}
                                    <div className="flex items-center justify-between">
                                        <span className="text-xs text-gray-500">{tool.resources}</span>
                                        <a 
                                            href="#" 
                                            className="flex items-center text-sm font-medium text-gray-700 hover:text-white transition-colors group-hover:text-white"
                                        >
                                            Explorer
                                            <svg className="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </SimpleAnimate>
                    ))}
                </div>
                
                {/* Bottom CTA */}
                <div className="mt-20 text-center">
                    <button className="group inline-flex items-center px-8 py-4 bg-white shadow-sm text-gray-700 font-semibold hover:shadow-lg hover:text-black hover:bg-lime-400 transition-all duration-200 transform hover:-translate-y-0.5">
                        <span>Voir tous les outils</span>
                        <svg className="w-5 h-5 ml-3 text-gray-400 group-hover:text-black group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    );
}

