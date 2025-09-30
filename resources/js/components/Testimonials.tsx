
export default function Testimonials() {
    // SVG component for user avatar
    const UserAvatar = ({ initials }: { initials: string }) => (
        <div className="w-full h-full flex items-center justify-center text-white font-bold">
            {initials}
        </div>
    );

    // Star rating component
    const StarRating = ({ rating }: { rating: number }) => (
        <div className="flex space-x-1">
            {[...Array(5)].map((_, i) => (
                <svg 
                    key={i} 
                    className={`w-4 h-4 ${i < rating ? 'text-[#F8B81D]' : 'text-gray-300'}`} 
                    fill="currentColor" 
                    viewBox="0 0 20 20"
                >
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            ))}
        </div>
    );

    const testimonials = [
        {
            id: 1,
            name: "Rodrigue Dira",
            role: "CEO Manaka",
            company: "Tech Startup",
            initials: "RD",
            rating: 5,
            text: "J'ai structuré mon idée d'application de suivi des révisions. On a fait un business model, un test auprès de 60 étudiants et j'ai signé un premier partenariat avec un centre privé. Je suis passé de 0 à 1200 utilisateurs en 4 mois."
        },
        {
            id: 2,
            name: "Fatou Diallo",
            role: "Fondatrice",
            company: "AgriTech Solutions",
            initials: "FD",
            rating: 5,
            text: "J'ai transformé mon projet agricole en entreprise viable. L'expertise en business model et en stratégie de marché a été déterminante. Aujourd'hui, nous touchons plus de 500 agriculteurs dans 3 régions."
        },
        {
            id: 3,
            name: "Moussa Koné",
            role: "Directeur Technique",
            company: "InnovTech Lab",
            initials: "MK",
            rating: 5,
            text: "J'ai pu développer ma plateforme de gestion d'élevage grâce à un accompagnement de qualité. Le mentorat technique et commercial m'a permis de lever 50 millions de FCFA et d'embaucher 8 personnes."
        }
    ];

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-white">
            {/* Decorative elements */}
            <div className="absolute inset-0 overflow-hidden">
                <div className="absolute top-0 left-0 w-64 h-64 rounded-full opacity-5 -translate-y-1/2 -translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
                <div className="absolute bottom-0 right-0 w-64 h-64 rounded-full opacity-5 translate-y-1/2 translate-x-1/2 blur-3xl" style={{ backgroundColor: '#F8B81D' }}></div>
            </div>

            <div className="max-w-7xl mx-auto relative z-10">
                {/* Section header */}
                <div className="text-center mb-20">
                    <span className="inline-block px-3 py-1 text-sm font-medium mb-4" style={{ backgroundColor: '#F8B81D20', color: '#F8B81D' }}>
                        Témoignages
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        Ce qu'en disent <span style={{ color: '#F8B81D' }}>nos entrepreneurs</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Découvrez les histoires de réussite de notre communauté d'entrepreneurs
                    </p>
                </div>

                {/* Testimonial cards */}
                <div className="grid md:grid-cols-3 gap-8 lg:gap-12">
                    {testimonials.map((testimonial, index) => (
                        <div key={testimonial.id} className="bg-white shadow-sm overflow-hidden group hover:shadow-lg transition-all duration-300 transform hover:-translate-y-2">
                            {/* Card header with yellow accent */}
                            <div className="h-3" style={{ backgroundColor: '#F8B81D' }}></div>
                            
                            <div className="p-8">
                                {/* Quote Icon */}
                                <div className="mb-6 flex justify-between items-center">
                                    <svg className="w-10 h-10 text-gray-200" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                                    </svg>
                                    <StarRating rating={testimonial.rating} />
                                </div>
                                
                                {/* Testimonial Text */}
                                <p className="text-gray-700 leading-relaxed mb-8 italic">
                                    "{testimonial.text}"
                                </p>
                                
                                {/* Profile Header */}
                                <div className="flex items-center">
                                    <div className="w-12 h-12 flex items-center justify-center mr-4 shadow-sm text-sm" style={{ backgroundColor: '#F8B81D' }}>
                                        <UserAvatar initials={testimonial.initials} />
                                    </div>
                                    <div>
                                        <h3 className="text-base font-poppins-bold text-gray-900">{testimonial.name}</h3>
                                        <p className="text-sm text-gray-500">
                                            {testimonial.role}, <span className="font-medium">{testimonial.company}</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
                
                {/* Bottom CTA */}
                <div className="mt-16 text-center">
                    <a 
                        href="#" 
                        className="inline-flex items-center px-6 py-3 shadow-sm text-base font-medium text-gray-700 bg-white hover:shadow-lg hover:text-black transition-all duration-200"
                        style={{ '--hover-bg': '#F8B81D' } as React.CSSProperties}
                        onMouseEnter={(e) => e.currentTarget.style.backgroundColor = '#F8B81D'}
                        onMouseLeave={(e) => e.currentTarget.style.backgroundColor = 'white'}
                    >
                        Voir plus de témoignages
                        <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    );
}