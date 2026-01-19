import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

export default function SaeRegister() {
    const [formData, setFormData] = useState({
        organizationName: '',
        contactPerson: '',
        email: '',
        password: '',
        confirmPassword: '',
        phone: '',
        address: '',
        description: '',
        website: '',
        acceptTerms: false
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Logique d'inscription pour SAE
        console.log('SAE register:', formData);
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
            <Head title="Inscription SAE" />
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
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h1 className="text-3xl font-jakarta-bold text-gray-900 mb-2">
                            Inscription SAE
                        </h1>
                        <p className="text-gray-600">
                            Rejoignez notre réseau de structures d'accompagnement
                        </p>
                    </div>

                    {/* Registration Form */}
                    <div className="bg-white shadow-sm p-8">
                        <form onSubmit={handleSubmit} className="space-y-6">
                            {/* Organization Information */}
                            <div>
                                <label htmlFor="organizationName" className="block text-sm font-medium text-gray-700 mb-2">
                                    Nom de l'organisation *
                                </label>
                                <input
                                    type="text"
                                    id="organizationName"
                                    name="organizationName"
                                    value={formData.organizationName}
                                    onChange={handleChange}
                                    required
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                    placeholder="Nom de votre SAE"
                                />
                            </div>

                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label htmlFor="contactPerson" className="block text-sm font-medium text-gray-700 mb-2">
                                        Personne de contact *
                                    </label>
                                    <input
                                        type="text"
                                        id="contactPerson"
                                        name="contactPerson"
                                        value={formData.contactPerson}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="Nom complet"
                                    />
                                </div>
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
                                        placeholder="contact@sae.com"
                                    />
                                </div>
                            </div>

                            <div className="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label htmlFor="phone" className="block text-sm font-medium text-gray-700 mb-2">
                                        Téléphone *
                                    </label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        value={formData.phone}
                                        onChange={handleChange}
                                        required
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="+33 1 23 45 67 89"
                                    />
                                </div>
                                <div>
                                    <label htmlFor="website" className="block text-sm font-medium text-gray-700 mb-2">
                                        Site web
                                    </label>
                                    <input
                                        type="url"
                                        id="website"
                                        name="website"
                                        value={formData.website}
                                        onChange={handleChange}
                                        className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors"
                                        placeholder="https://www.sae.com"
                                    />
                                </div>
                            </div>

                            {/* Address */}
                            <div>
                                <label htmlFor="address" className="block text-sm font-medium text-gray-700 mb-2">
                                    Adresse *
                                </label>
                                <textarea
                                    id="address"
                                    name="address"
                                    value={formData.address}
                                    onChange={handleChange}
                                    rows={3}
                                    required
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Adresse complète de votre organisation"
                                />
                            </div>

                            {/* Description */}
                            <div>
                                <label htmlFor="description" className="block text-sm font-medium text-gray-700 mb-2">
                                    Description de votre SAE *
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    value={formData.description}
                                    onChange={handleChange}
                                    rows={4}
                                    required
                                    className="w-full px-4 py-3 border-0 bg-gray-50 focus:ring-2 focus:ring-lime-400 focus:bg-white transition-colors resize-none"
                                    placeholder="Décrivez votre structure d'accompagnement, vos services, votre expertise..."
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
                                Créer mon compte SAE
                            </button>
                        </form>

                        {/* Divider */}
                        <div className="mt-8 pt-6 border-t border-gray-200">
                            <div className="text-center">
                                <p className="text-sm text-gray-600 mb-4">
                                    Déjà un compte SAE ?
                                </p>
                                <Link
                                    href="/sae/login"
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

