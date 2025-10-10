import { useState } from 'react';

export default function FAQ() {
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
        }
    ];

    const toggleQuestion = (id: number) => {
        setOpenQuestion(openQuestion === id ? -1 : id);
    };

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-white">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>
            
            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-16">
                    <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                        FAQ
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Questions <span className="text-lime-600">fréquemment posées</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Trouvez rapidement les réponses à vos questions les plus courantes
                    </p>
                </div>

                <div className="grid lg:grid-cols-2 gap-12 items-start">
                    {/* Left Column - FAQ Illustration */}
                    <div className="text-center lg:text-left">
                        <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                            <img src="/images/FAQ.png" alt="FAQ" className="mx-auto lg:mx-0" />
                        </div>
                    </div>

                    {/* Right Column - FAQ List */}
                    <div className="space-y-4">
                        {faqs.map((faq) => (
                            <div key={faq.id} className="bg-white shadow-sm hover:shadow-lg transition-all duration-300">
                                <button
                                    onClick={() => toggleQuestion(faq.id)}
                                    className="w-full flex items-center justify-between text-left p-6 hover:text-white transition-colors"
                                >
                                    <span className="text-lg font-poppins-semibold text-gray-900 pr-4">
                                        {faq.question}
                                    </span>
                                    <svg
                                        className={`w-5 h-5 text-gray-500 transform transition-transform ${
                                            openQuestion === faq.id ? 'rotate-180' : ''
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
                                        <div className="bg-gray-50 border-2 border-gray-200 p-4">
                                            <p className="text-gray-700 leading-relaxed">
                                                {faq.answer}
                                            </p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </section>
    );
}