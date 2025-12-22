import { useState } from 'react';
import { Plus, Minus, HelpCircle } from 'lucide-react';

export default function FAQ() {
    const [openQuestion, setOpenQuestion] = useState<number | null>(0);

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
            question: "Quels types de ressources puis-je trouver ?",
            answer: "Vous trouverez des guides pratiques, des tutoriels vidéo, des outils de simulation, des modèles de business plan et bien plus encore."
        },
        {
            id: 3,
            question: "Comment participer aux événements ?",
            answer: "Consultez régulièrement la section événements de la plateforme et inscrivez-vous aux activités qui vous intéressent (workshops, hackathons, démo days)."
        },
        {
            id: 4,
            question: "Comment contacter le support ?",
            answer: "Vous pouvez nous contacter via le formulaire de contact disponible sur la plateforme ou par email à l'adresse contact@hub-africa.tg"
        }
    ];

    const toggleQuestion = (id: number) => {
        setOpenQuestion(openQuestion === id ? null : id);
    };

    return (
        <section id='faq' className="py-24 px-6 lg:px-16 bg-white">
            <div className="max-w-7xl mx-auto">
                <div className="grid lg:grid-cols-2 gap-16 items-center">
                    {/* Left Column - Image */}
                    <div className="relative">
                        <div className="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/5] lg:aspect-auto lg:h-[600px]">
                            <img
                                src="https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80"
                                alt="Équipe discutant du projet"
                                className="w-full h-full object-cover"
                            />
                            {/* Overlay Gradient */}
                            <div className="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>

                            {/* Floating Card */}
                            <div className="absolute bottom-8 left-8 right-8 bg-white/95 backdrop-blur-sm p-6 rounded-xl shadow-lg border border-white/20">
                                <div className="flex items-center gap-4">
                                    <div className="p-3 bg-brand-secondary/10 rounded-full text-brand-secondary">
                                        <HelpCircle className="w-6 h-6" />
                                    </div>
                                    <div>
                                        <p className="text-sm font-medium text-gray-500">Besoin d'aide ?</p>
                                        <p className="text-lg font-bold text-gray-900">Notre équipe est là pour vous.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Decorative Pattern */}
                        <div className="absolute -z-10 top-12 -left-12 w-64 h-64 bg-brand-secondary/5 rounded-full blur-3xl opacity-60"></div>
                        <div className="absolute -z-10 bottom-12 -right-12 w-64 h-64 bg-yellow-50 rounded-full blur-3xl opacity-60"></div>
                    </div>

                    {/* Right Column - FAQ Content */}
                    <div>
                        <div className="mb-12">
                            <span className="inline-block px-4 py-1.5 bg-brand-secondary/5 text-brand-secondary text-sm font-semibold rounded-full mb-4">
                                FAQ
                            </span>
                            <h2 className="text-4xl font-bold text-gray-900 leading-tight mb-6">
                                Questions <span className="text-brand-secondary">Fréquentes</span>
                            </h2>
                            <p className="text-lg text-gray-600">
                                Tout ce que vous devez savoir pour bien démarrer sur la plateforme Hub-Africa.
                            </p>
                        </div>

                        <div className="space-y-4">
                            {faqs.map((faq) => (
                                <div
                                    key={faq.id}
                                    className={`border rounded-xl transition-all duration-300 ${openQuestion === faq.id
                                        ? 'border-brand-secondary/20 bg-brand-secondary/5 shadow-sm'
                                        : 'border-gray-200 hover:border-brand-secondary/20 hover:bg-gray-50'
                                        }`}
                                >
                                    <button
                                        onClick={() => toggleQuestion(faq.id)}
                                        className="w-full flex items-center justify-between p-6 text-left"
                                    >
                                        <span className={`text-lg font-semibold transition-colors ${openQuestion === faq.id ? 'text-brand-secondary' : 'text-gray-900'
                                            }`}>
                                            {faq.question}
                                        </span>
                                        <span className={`ml-4 flex-shrink-0 p-1 rounded-full border transition-all ${openQuestion === faq.id
                                            ? 'bg-brand-secondary border-brand-secondary text-white rotate-180'
                                            : 'border-gray-300 text-gray-500'
                                            }`}>
                                            {openQuestion === faq.id ? (
                                                <Minus className="w-4 h-4" />
                                            ) : (
                                                <Plus className="w-4 h-4" />
                                            )}
                                        </span>
                                    </button>

                                    <div
                                        className={`overflow-hidden transition-all duration-300 ease-in-out ${openQuestion === faq.id ? 'max-h-48 opacity-100' : 'max-h-0 opacity-0'
                                            }`}
                                    >
                                        <div className="px-6 pb-6 text-gray-600 leading-relaxed">
                                            {faq.answer}
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>

                        <div className="mt-10">
                            <a
                                href="#contact"
                                className="inline-flex items-center font-semibold text-brand-secondary hover:text-brand-secondary/80 transition-colors"
                            >
                                Vous avez d'autres questions ?
                                <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}
