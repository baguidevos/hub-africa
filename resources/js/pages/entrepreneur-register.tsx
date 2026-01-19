import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

export default function EntrepreneurRegister() {
    const [formData, setFormData] = useState({
        firstName: '',
        lastName: '',
        email: '',
        password: '',
        confirmPassword: '',
        phone: '',
        projectDescription: '',
        acceptTerms: false
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Logique d'inscription pour entrepreneur
        console.log('Entrepreneur register:', formData);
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
            <Head title="Inscription Entrepreneur" />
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
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h1 className="text-3xl font-jakarta-bold text-gray-900 mb-2">
                            Inscription Entrepreneur
                        </h1>
                        <p className="text-gray-600">
                            Rejoignez notre communauté d'entrepreneurs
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
                                        placeholder="votre@email.com"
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

                            {/* Project Description */}
                            <div>
                                <label htmlFor="projectDescription" className="block text-sm font-medium text-gray-700 mb-2">
                                    Description de votre projet
                                </label>
                                <textarea
                                    id="projectDescription"
                                    name="projectDescription"
                                    value={formData.projectDescription}
                                    onChange={handleChange}
                                    rows={4}
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Décrivez brièvement votre projet entrepreneurial..."
                                />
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
                                Créer mon compte entrepreneur
                            </button>
                        </form>

                        {/* Divider */}
                        <div className="mt-8 pt-6 border-t border-gray-200">
                            <div className="text-center">
                                <p className="text-sm text-gray-600 mb-4">
                                    Déjà un compte ?
                                </p>
                                <Link
                                    href="/entrepreneur/login"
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

