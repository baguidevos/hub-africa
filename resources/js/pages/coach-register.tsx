import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

export default function CoachRegister() {
    const [formData, setFormData] = useState({
        firstName: '',
        lastName: '',
        email: '',
        password: '',
        confirmPassword: '',
        phone: '',
        experience: '',
        specializations: '',
        certifications: '',
        acceptTerms: false
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Logique d'inscription pour Coach
        console.log('Coach register:', formData);
    };

    const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement>) => {
        const { name, value, type } = e.target;
        const checked = (e.target as HTMLInputElement).checked;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? checked : value
        }));
    };

    return (
        <div className="min-h-screen bg-white font-jakarta-sans">
            <Head title="Inscription Coach" />
            <AppBar />

            <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>

                <div className="max-w-2xl mx-auto relative z-10">
                    {/* Header */}
                    <div className="text-center mb-8">
                        <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mx-auto mb-4">
                            <svg className="w-8 h-8 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                            </svg>
                        </div>
                        <h1 className="text-3xl font-jakarta-bold text-gray-900 mb-2">
                            Inscription Coach
                        </h1>
                        <p className="text-gray-600">
                            Rejoignez notre réseau de coaches experts
                        </p>
                    </div>

                    {/* Registration Form */}
                    <div className="bg-white shadow-sm p-8">
                        <form onSubmit={handleSubmit} className="space-y-6">
                            {/* Personal Information */}
                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label htmlFor="firstName" className="block text-sm font-medium text-gray-700 mb-2">
                                        Prénom *
                                    </label>
                                    <input
                                        type="text"
                                        id="firstName"
                                        name="firstName"
                                        value={formData.firstName}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="Votre prénom"
                                    />
                                </div>
                                <div>
                                    <label htmlFor="lastName" className="block text-sm font-medium text-gray-700 mb-2">
                                        Nom *
                                    </label>
                                    <input
                                        type="text"
                                        id="lastName"
                                        name="lastName"
                                        value={formData.lastName}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="Votre nom"
                                    />
                                </div>
                            </div>

                            {/* Contact Information */}
                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                                        Adresse email *
                                    </label>
                                    <input
                                        type="email"
                                        id="email"
                                        name="email"
                                        value={formData.email}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="coach@email.com"
                                    />
                                </div>
                                <div>
                                    <label htmlFor="phone" className="block text-sm font-medium text-gray-700 mb-2">
                                        Téléphone
                                    </label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        value={formData.phone}
                                        onChange={handleChange}
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="+33 6 12 34 56 78"
                                    />
                                </div>
                            </div>

                            {/* Professional Information */}
                            <div>
                                <label htmlFor="experience" className="block text-sm font-medium text-gray-700 mb-2">
                                    Expérience professionnelle *
                                </label>
                                <textarea
                                    id="experience"
                                    name="experience"
                                    value={formData.experience}
                                    onChange={handleChange}
                                    rows={4}
                                    required
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Décrivez votre parcours professionnel et votre expérience dans l'accompagnement entrepreneurial..."
                                />
                            </div>

                            <div>
                                <label htmlFor="specializations" className="block text-sm font-medium text-gray-700 mb-2">
                                    Spécialisations *
                                </label>
                                <textarea
                                    id="specializations"
                                    name="specializations"
                                    value={formData.specializations}
                                    onChange={handleChange}
                                    rows={3}
                                    required
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Listez vos domaines d'expertise (ex: finance, marketing, stratégie, innovation, etc.)"
                                />
                            </div>

                            <div>
                                <label htmlFor="certifications" className="block text-sm font-medium text-gray-700 mb-2">
                                    Certifications et formations
                                </label>
                                <textarea
                                    id="certifications"
                                    name="certifications"
                                    value={formData.certifications}
                                    onChange={handleChange}
                                    rows={3}
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Mentionnez vos certifications, diplômes, formations en coaching ou entrepreneuriat..."
                                />
                            </div>

                            {/* Password */}
                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-2">
                                        Mot de passe *
                                    </label>
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        value={formData.password}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="••••••••"
                                    />
                                </div>
                                <div>
                                    <label htmlFor="confirmPassword" className="block text-sm font-medium text-gray-700 mb-2">
                                        Confirmer le mot de passe *
                                    </label>
                                    <input
                                        type="password"
                                        id="confirmPassword"
                                        name="confirmPassword"
                                        value={formData.confirmPassword}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="••••••••"
                                    />
                                </div>
                            </div>

                            {/* Terms */}
                            <div className="flex items-start">
                                <input
                                    type="checkbox"
                                    id="acceptTerms"
                                    name="acceptTerms"
                                    checked={formData.acceptTerms}
                                    onChange={handleChange}
                                    required
                                    className="h-4 w-4 text-lime-600 focus:ring-lime-400 border-gray-300 rounded mt-1"
                                />
                                <label htmlFor="acceptTerms" className="ml-2 block text-sm text-gray-700">
                                    J'accepte les{' '}
                                    <Link href="#" className="text-lime-600 hover:text-lime-600">
                                        conditions d'utilisation
                                    </Link>
                                    {' '}et la{' '}
                                    <Link href="#" className="text-lime-600 hover:text-lime-600">
                                        politique de confidentialité
                                    </Link>
                                </label>
                            </div>

                            {/* Submit Button */}
                            <button
                                type="submit"
                                className="w-full bg-lime-400 hover:bg-lime-600 text-white font-medium py-3 px-4 shadow-sm hover:shadow-lg transition-all duration-200"
                            >
                                Créer mon compte coach
                            </button>
                        </form>

                        {/* Divider */}
                        <div className="mt-8 pt-6 border-t border-gray-200">
                            <div className="text-center">
                                <p className="text-sm text-gray-600 mb-4">
                                    Déjà un compte coach ?
                                </p>
                                <Link
                                    href="/coach/login"
                                    className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                                >
                                    <span className="font-medium">Se connecter</span>
                                    <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                </Link>
                            </div>
                        </div>

                        {/* Back to Selection */}
                        <div className="mt-6 text-center">
                            <Link
                                href="/account-type-selection"
                                className="text-sm text-gray-500 hover:text-lime-600 transition-colors"
                            >
                                ← Retour à la sélection de profil
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <Footer />
        </div>
    );
}

