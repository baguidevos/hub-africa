import { Mail, Phone, MapPin, Send } from 'lucide-react';

export default function Contact() {
    return (
        <section id="contact" className="py-24 px-6 lg:px-16 bg-gray-50">
            <div className="max-w-7xl mx-auto">
                {/* Header */}
                <div className="text-center mb-16 max-w-3xl mx-auto">
                    <span className="inline-block px-4 py-1.5 bg-brand-secondary/5 text-brand-secondary text-sm font-semibold rounded-full mb-6">
                        Contact
                    </span>
                    <h2 className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-6">
                        Nous <span className="text-brand-secondary">Contacter</span>
                    </h2>
                    <p className="text-lg text-gray-600">
                        Une question ? Besoin d'aide ? Notre équipe est là pour vous accompagner.
                    </p>
                </div>

                <div className="grid lg:grid-cols-5 gap-12">
                    {/* Left - Contact Info */}
                    <div className="lg:col-span-2 space-y-6">
                        {/* Email */}
                        <div className="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                            <div className="p-3 bg-brand-secondary/5 rounded-lg text-brand-secondary">
                                <Mail className="w-5 h-5" />
                            </div>
                            <div>
                                <h3 className="font-semibold text-gray-900 mb-1">Email</h3>
                                <p className="text-brand-secondary font-medium">contact@hub-africa.tg</p>
                                <p className="text-sm text-gray-500 mt-1">Réponse sous 24h</p>
                            </div>
                        </div>

                        {/* Phone */}
                        <div className="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                            <div className="p-3 bg-brand-secondary/5 rounded-lg text-brand-secondary">
                                <Phone className="w-5 h-5" />
                            </div>
                            <div>
                                <h3 className="font-semibold text-gray-900 mb-1">Téléphone</h3>
                                <p className="text-brand-secondary font-medium">+228 90 90 90 90</p>
                                <p className="text-sm text-gray-500 mt-1">Lun - Ven, 9h - 18h</p>
                            </div>
                        </div>

                        {/* Location */}
                        <div className="flex items-start gap-4 p-6 bg-white rounded-xl border border-gray-100 hover:shadow-md transition-shadow">
                            <div className="p-3 bg-brand-secondary/5 rounded-lg text-brand-secondary">
                                <MapPin className="w-5 h-5" />
                            </div>
                            <div>
                                <h3 className="font-semibold text-gray-900 mb-1">Adresse</h3>
                                <p className="text-gray-600">Lomé, Togo</p>
                            </div>
                        </div>
                    </div>

                    {/* Right - Contact Form */}
                    <div className="lg:col-span-3">
                        <div className="bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                            <h3 className="text-xl font-bold text-gray-900 mb-6">Envoyez-nous un message</h3>

                            <form className="space-y-5">
                                <div className="grid sm:grid-cols-2 gap-5">
                                    <div>
                                        <label htmlFor="lastName" className="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                                        <input
                                            type="text"
                                            id="lastName"
                                            className="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-secondary/20 focus:border-brand-secondary transition-colors"
                                            placeholder="Votre nom"
                                        />
                                    </div>
                                    <div>
                                        <label htmlFor="firstName" className="block text-sm font-medium text-gray-700 mb-2">Prénom</label>
                                        <input
                                            type="text"
                                            id="firstName"
                                            className="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-secondary/20 focus:border-brand-secondary transition-colors"
                                            placeholder="Votre prénom"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                    <input
                                        type="email"
                                        id="email"
                                        className="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-secondary/20 focus:border-brand-secondary transition-colors"
                                        placeholder="votre@email.com"
                                    />
                                </div>

                                <div>
                                    <label htmlFor="message" className="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                    <textarea
                                        id="message"
                                        rows={5}
                                        className="w-full px-4 py-3 rounded-lg border border-gray-200 focus:ring-2 focus:ring-brand-secondary/20 focus:border-brand-secondary transition-colors resize-none"
                                        placeholder="Comment pouvons-nous vous aider ?"
                                    ></textarea>
                                </div>

                                <button
                                    type="submit"
                                    className="w-full flex items-center justify-center gap-2 px-6 py-4 bg-brand-secondary text-white font-semibold rounded-xl hover:bg-brand-secondary/90 transition-colors"
                                >
                                    <Send className="w-4 h-4" />
                                    Envoyer le message
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}