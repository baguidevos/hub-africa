import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

export default function CoachLogin() {
    const [formData, setFormData] = useState({
        email: '',
        password: '',
        remember: false
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        // Logique de connexion pour Coach
        console.log('Coach login:', formData);
    };

    const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const { name, value, type, checked } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: type === 'checkbox' ? checked : value
        }));
    };

    return (
        <div className="min-h-screen bg-white font-jakarta-sans">
            <Head title="Connexion Coach" />
            <AppBar />

            <div className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>

                <div className="max-w-md mx-auto relative z-10">
                    {/* Header */}
                    <div className="text-center mb-8">
                        <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mx-auto mb-4">
                            <svg className="w-8 h-8 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                            </svg>
                        </div>
                        <h1 className="text-3xl font-jakarta-bold text-gray-900 mb-2">
                            Connexion Coach
                        </h1>
                        <p className="text-gray-600">
                            Accédez à votre espace coach
                        </p>
                    </div>

                    {/* Login Form */}
                    <div className="bg-white shadow-sm p-8">
                        <form onSubmit={handleSubmit} className="space-y-6">
                            {/* Email */}
                            <div>
                                <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                                    Adresse email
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

                            {/* Password */}
                            <div>
                                <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-2">
                                    Mot de passe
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

                            {/* Remember & Forgot */}
                            <div className="flex items-center justify-between">
                                <div className="flex items-center">
                                    <input
                                        type="checkbox"
                                        id="remember"
                                        name="remember"
                                        checked={formData.remember}
                                        onChange={handleChange}
                                        className="h-4 w-4 text-lime-600 focus:ring-lime-400 border-gray-300 rounded"
                                    />
                                    <label htmlFor="remember" className="ml-2 block text-sm text-gray-700">
                                        Se souvenir de moi
                                    </label>
                                </div>
                                <Link href="#" className="text-sm text-lime-600 hover:text-lime-600">
                                    Mot de passe oublié ?
                                </Link>
                            </div>

                            {/* Submit Button */}
                            <button
                                type="submit"
                                className="w-full bg-lime-400 hover:bg-lime-600 text-white font-medium py-3 px-4 shadow-sm hover:shadow-lg transition-all duration-200"
                            >
                                Se connecter
                            </button>
                        </form>

                        {/* Divider */}
                        <div className="mt-8 pt-6 border-t border-gray-200">
                            <div className="text-center">
                                <p className="text-sm text-gray-600 mb-4">
                                    Pas encore de compte coach ?
                                </p>
                                <Link
                                    href="/coach/register"
                                    className="inline-flex items-center px-6 py-3 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-white shadow-sm hover:shadow-lg transition-all duration-200"
                                >
                                    <span className="font-medium">Créer un compte coach</span>
                                    <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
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

