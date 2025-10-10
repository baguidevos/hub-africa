import { useState } from 'react';

export default function FAQ() {
    // Styles CSS pour les effets d'image
    const imageStyles = `
        .image-container {
            position: relative;
            overflow: hidden;
        }
        
        .image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
            z-index: 1;
        }
        
        .image-container:hover::before {
            left: 100%;
        }
    `;
    const [openQuestion, setOpenQuestion] = useState(0);

    const faqs = [
        {
            id: 0,
            question: "Qui peut rejoindre la plateforme ?",
            answer: "La plateforme est ouverte aux étudiants, jeunes diplômés, entrepreneurs, structures d'accompagnement et universités souhaitant collaborer et partager des ressources."
        },
        {
            id: 1,
            question: "L'inscription est-elle gratuite ?",
            answer: "Oui, l'inscription sur la plateforme est entièrement gratuite pour tous les utilisateurs."
        },
        {
            id: 2,
            question: "Quels types de ressources puis-je trouver sur la plateforme ?",
            answer: "Vous trouverez des guides pratiques, des tutoriels vidéo, des outils de simulation, des modèles de business plan et bien plus encore."
        },
        {
            id: 3,
            question: "Comment puis-je participer aux événements (workshops, hackathons, démo days) ?",
            answer: "Consultez régulièrement la section événements de la plateforme et inscrivez-vous aux activités qui vous intéressent."
        },
        {
            id: 4,
            question: "Comment puis-je contacter l'équipe de support ?",
            answer: "Vous pouvez nous contacter via le formulaire de contact disponible sur la plateforme ou par email à l'adresse support@iyba-seed.org"
        },
        {
            id: 5,
            question: "La plateforme est-elle disponible en plusieurs langues ?",
            answer: "Actuellement, la plateforme est disponible en français. Nous travaillons sur l'ajout d'autres langues locales."
        }
    ];

    const toggleQuestion = (id: number) => {
        setOpenQuestion(openQuestion === id ? -1 : id);
    };

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-gray-50/30">
            <style>{imageStyles}</style>
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-16">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                        Questions fréquentes
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Trouvez vos <span className="text-lime-600">réponses</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Découvrez les réponses aux questions les plus courantes sur notre plateforme
                    </p>
                </div>

                <div className="grid lg:grid-cols-2 gap-12 items-start">
                    {/* Left Column - FAQ Illustration */}
                    <div className="text-center lg:text-left">
                        <div className="relative group">
                            {/* Image Container */}
                            <div className="image-container">
                                <img 
                                    src="/images/FAQ.png" 
                                    alt="FAQ" 
                                    className="mx-auto lg:mx-0 w-full max-w-md transition-transform duration-500 group-hover:scale-105" 
                                />
                            </div>
                            
                            {/* Floating Elements */}
                            <div className="absolute -top-4 -right-4 w-8 h-8 rounded-full opacity-60 group-hover:opacity-80 transition-opacity duration-300" style={{ backgroundColor: '#F8B81D' }}></div>
                            <div className="absolute -bottom-4 -left-4 w-6 h-6 rounded-full opacity-40 group-hover:opacity-60 transition-opacity duration-300" style={{ backgroundColor: '#F8B81D' }}></div>
                            <div className="absolute top-1/2 -right-2 w-4 h-4 rounded-full opacity-30 group-hover:opacity-50 transition-opacity duration-300" style={{ backgroundColor: '#F8B81D' }}></div>
                            
                            {/* Additional Decorative Elements */}
                            <div className="absolute -top-2 -left-2 w-12 h-12 rounded-full opacity-20 group-hover:opacity-30 transition-opacity duration-300" style={{ backgroundColor: '#F8B81D' }}></div>
                            <div className="absolute -bottom-2 -right-2 w-10 h-10 rounded-full opacity-15 group-hover:opacity-25 transition-opacity duration-300" style={{ backgroundColor: '#F8B81D' }}></div>
                        </div>
                    </div>

                    {/* Right Column - FAQ List */}
                    <div className="space-y-4">
                        {faqs.map((faq) => (
                            <div key={faq.id} className="bg-white shadow-sm border border-gray-200/50 hover:shadow-lg transition-all duration-300">
                                <button
                                    onClick={() => toggleQuestion(faq.id)}
                                    className="w-full flex items-center justify-between text-left p-6 group"
                                >
                                    <div className="flex items-start space-x-4 flex-1">
                                        <div className="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 mt-1" style={{ backgroundColor: '#F8B81D' }}>
                                            <svg className="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/>
                                            </svg>
                                        </div>
                                        <span className="text-lg font-semibold text-gray-900 group-hover:text-lime-600 transition-colors pr-4">
                                            {faq.question}
                                        </span>
                                    </div>
                                    <svg
                                        className={`w-5 h-5 text-gray-500 transform transition-transform duration-200 ${
                                            openQuestion === faq.id ? 'rotate-180 text-lime-600' : ''
                                        }`}
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>
                                
                                {openQuestion === faq.id && (
                                    <div className="px-6 pb-6">
                                        <div className="ml-12">
                                            <div className="bg-gray-50 border-l-4 border-lime-400 p-4 rounded-r-lg">
                                                <p className="text-gray-700 leading-relaxed">
                                                    {faq.answer}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>

                {/* Bottom CTA */}
                <div className="mt-20 text-center">
                    <div className="bg-white shadow-sm border border-gray-200/50 p-8 max-w-2xl mx-auto">
                        <div className="w-12 h-12 rounded-lg flex items-center justify-center mx-auto mb-4" style={{ backgroundColor: '#F8B81D' }}>
                            <svg className="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                            </svg>
                        </div>
                        <h3 className="text-xl font-bold text-gray-900 mb-3">Vous avez d'autres questions ?</h3>
                        <p className="text-gray-600 mb-6">Notre équipe est là pour vous aider. N'hésitez pas à nous contacter.</p>
                        <a 
                            href="#contact"
                            className="group inline-flex items-center px-6 py-3 text-white font-semibold transition-all duration-200 hover:shadow-lg"
                            style={{ backgroundColor: '#F8B81D' }}
                        >
                            <span className="mr-2">Nous contacter</span>
                            <svg className="w-5 h-5 group-hover:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}