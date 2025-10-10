export default function Contact() {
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
                        Contact
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                        <span className="text-lime-600">Contactez-nous</span>
                    </h2>
                    <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                        Nous sommes là pour vous aider ! Que vous ayez une question sur la plateforme, besoin d'assistance ou l'envie de proposer une collaboration.
                    </p>
                </div>

                <div className="grid lg:grid-cols-2 gap-12 items-start">
                    {/* Left Section - Contact Information */}
                    <div className="space-y-8">
                        {/* Contact Details Cards */}
                        <div className="space-y-6">
                            {/* Email Card */}
                            <div className="bg-white shadow-sm p-6 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-4">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                        </svg>
                                    </div>
                                    <h3 className="text-lg font-poppins-semibold text-gray-900">Email</h3>
                                </div>
                                <p className="text-gray-600 font-medium">contact@entrepreneurs.com</p>
                                <p className="text-sm text-gray-500 mt-2">Réponse sous 24h</p>
                            </div>

                            {/* Phone Card */}
                            <div className="bg-white shadow-sm p-6 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-4">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                                        </svg>
                                    </div>
                                    <h3 className="text-lg font-poppins-semibold text-gray-900">Téléphone</h3>
                                </div>
                                <p className="text-gray-600 font-medium">+228 90 90 90 90</p>
                                <p className="text-sm text-gray-500 mt-2">Disponible du lundi au vendredi, 9h-18h</p>
                            </div>

                            {/* Availability Card */}
                            <div className="bg-white shadow-sm p-6 hover:shadow-lg transition-all duration-300">
                                <div className="flex items-center mb-4">
                                    <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clipRule="evenodd" />
                                        </svg>
                                    </div>
                                    <h3 className="text-lg font-poppins-semibold text-gray-900">Horaires</h3>
                                </div>
                                <p className="text-gray-600 font-medium">Lundi - Vendredi</p>
                                <p className="text-sm text-gray-500 mt-2">9h00 - 18h00 (GMT)</p>
                            </div>
                        </div>
                    </div>
                    
                    {/* Right Section - Contact Form */}
                    <div className="bg-white shadow-sm p-8 hover:shadow-lg transition-all duration-300">
                        <h3 className="text-2xl font-poppins-bold text-gray-900 mb-6">Envoyez-nous un message</h3>
                        <form className="space-y-6">
                            {/* Name Fields Row */}
                            <div className="grid grid-cols-2 gap-4">
                                {/* Last Name */}
                                <div>
                                    <label htmlFor="lastName" className="block text-gray-900 font-medium mb-2">
                                        Nom
                                    </label>
                                    <input
                                        type="text"
                                        id="lastName"
                                        name="lastName"
                                        className="w-full px-4 py-3 shadow-sm focus:ring-2 focus:ring-lime-400 focus:border-transparent transition-colors"
                                        placeholder="Votre nom"
                                    />
                                </div>
                                
                                {/* First Name */}
                                <div>
                                    <label htmlFor="firstName" className="block text-gray-900 font-medium mb-2">
                                        Prénom
                                    </label>
                                    <input
                                        type="text"
                                        id="firstName"
                                        name="firstName"
                                        className="w-full px-4 py-3 shadow-sm focus:ring-2 focus:ring-lime-400 focus:border-transparent transition-colors"
                                        placeholder="Votre prénom"
                                    />
                                </div>
                            </div>
                            
                            {/* Email Field */}
                            <div>
                                <label htmlFor="email" className="block text-gray-900 font-medium mb-2">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    className="w-full px-4 py-3 shadow-sm focus:ring-2 focus:ring-lime-400 focus:border-transparent transition-colors"
                                    placeholder="votre@email.com"
                                />
                            </div>
                            
                            {/* Message Field */}
                            <div>
                                <label htmlFor="message" className="block text-gray-900 font-medium mb-2">
                                    Votre message
                                </label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows={6}
                                    className="w-full px-4 py-3 shadow-sm focus:ring-2 focus:ring-lime-400 focus:border-transparent transition-colors resize-none"
                                    placeholder="Décrivez votre demande..."
                                ></textarea>
                            </div>
                            
                            {/* Submit Button */}
                            <div className="flex justify-end">
                                <button
                                    type="submit"
                                    className="bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-black px-8 py-3 font-medium shadow-sm hover:shadow-lg transition-all duration-200"
                                >
                                    Envoyer le message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    );
}