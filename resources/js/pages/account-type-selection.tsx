import React from 'react';
import { Head } from '@inertiajs/react';
import { motion } from 'framer-motion';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import { Zap, Building2, Users, ArrowRight, LogIn, CheckCircle } from 'lucide-react';

export default function AccountTypeSelection() {
    const accountTypes = [
        {
            id: 'entrepreneur',
            title: 'Entrepreneur',
            description: 'Vous avez une idée innovante et souhaitez la transformer en projet viable ? Rejoignez notre communauté d\'entrepreneurs.',
            icon: Zap,
            color: 'blue',
            features: [
                'Accompagnement personnalisé',
                'Accès aux ressources',
                'Réseau d\'entrepreneurs',
                'Formations spécialisées'
            ],
            loginPath: '/entrepreneur/login',
            registerPath: '/entrepreneur/register'
        },
        {
            id: 'saes',
            title: 'SAE',
            description: 'Structure d\'Accompagnement à l\'Entrepreneuriat, participez à l\'écosystème entrepreneurial et accompagnez les projets.',
            icon: Building2,
            color: 'yellow',
            features: [
                'Gestion des projets',
                'Outils d\'accompagnement',
                'Tableau de bord complet',
                'Rapports et analyses'
            ],
            loginPath: '/saes/login',
            registerPath: '/saes/register'
        },
        {
            id: 'coachs',
            title: 'Coach',
            description: 'Expert en entrepreneuriat, partagez votre expertise et accompagnez les entrepreneurs dans leur parcours de création.',
            icon: Users,
            color: 'blue',
            features: [
                'Mentorat personnalisé',
                'Outils de coaching',
                'Suivi des entrepreneurs',
                'Certification professionnelle'
            ],
            loginPath: '/coachs/login',
            registerPath: '/coachs/register'
        },
        {
            id: 'partenaire',
            title: 'Partenaire',
            description: 'Acteur institutionnel ou privé souhaitant soutenir et monitorer l\'écosystème entrepreneurial à travers les SAE.',
            icon: Users,
            color: 'green',
            features: [
                'Suivi des SAE et projets',
                'Monitoring des performances',
                'Accès aux rapports d\'impact',
                'Visualisation des livrables'
            ],
            loginPath: '/partenaire/login',
            registerPath: '/partenaire/register'
        }
    ];

    const fadeInUp = {
        initial: { opacity: 0, y: 20 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 0.5 }
    };

    const stagger = {
        animate: {
            transition: {
                staggerChildren: 0.1
            }
        }
    };

    return (
        <div className="min-h-screen bg-gray-50 font-sans">
            <Head title="Choix du Type de Compte" />
            <AppBar />

            {/* Hero Section */}
            <section className="pt-32 pb-20 px-6 lg:px-16 relative overflow-hidden">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden pointer-events-none">
                    <div className="absolute top-0 left-0 w-96 h-96 bg-brand-primary/10 rounded-full -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-96 h-96 bg-brand-secondary/10 rounded-full translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>

                <div className="max-w-7xl mx-auto relative z-10">
                    {/* Section Header */}
                    <motion.div
                        initial="initial"
                        animate="animate"
                        variants={stagger}
                        className="text-center mb-20"
                    >
                        <motion.div variants={fadeInUp} className="inline-block">
                            <span className="inline-flex items-center px-4 py-2 bg-brand-primary/10 text-brand-secondary text-sm font-bold rounded-full mb-6 border border-brand-primary/20">
                                Rejoignez Hub-Africa
                            </span>
                        </motion.div>
                        <motion.h1 variants={fadeInUp} className="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                            Choisissez votre <span className="text-brand-primary">profil</span>
                        </motion.h1>
                        <motion.p variants={fadeInUp} className="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                            Sélectionnez le type de compte qui correspond le mieux à votre rôle dans l'écosystème entrepreneurial.
                        </motion.p>
                    </motion.div>

                    {/* Account Types Grid */}
                    <motion.div
                        initial="initial"
                        animate="animate"
                        variants={stagger}
                        className="grid md:grid-cols-3 gap-8 mb-20"
                    >
                        {accountTypes.map((type, index) => {
                            const Icon = type.icon;
                            const isHighlighted = type.color === 'yellow';

                            return (
                                <motion.div
                                    key={type.id}
                                    variants={fadeInUp}
                                    whileHover={{ y: -8 }}
                                    className={`group relative bg-white rounded-3xl p-8 shadow-sm border transition-all duration-300 ${isHighlighted
                                        ? 'border-brand-primary/30 hover:border-brand-primary shadow-brand-primary/10'
                                        : 'border-gray-100 hover:border-brand-secondary/30 hover:shadow-lg'
                                        }`}
                                >


                                    {/* Icon */}
                                    <div className="flex justify-center mb-6">
                                        <div className={`w-20 h-20 rounded-2xl flex items-center justify-center transition-all duration-300 ${isHighlighted
                                            ? 'bg-brand-primary/10 text-brand-secondary group-hover:bg-brand-primary group-hover:text-white'
                                            : 'bg-brand-secondary/5 text-brand-secondary group-hover:bg-brand-secondary group-hover:text-white'
                                            }`}>
                                            <Icon className="w-10 h-10" />
                                        </div>
                                    </div>

                                    {/* Title */}
                                    <h3 className="text-2xl font-bold text-gray-900 mb-4 text-center">
                                        {type.title}
                                    </h3>

                                    {/* Description */}
                                    <p className="text-gray-600 mb-6 leading-relaxed text-center text-sm">
                                        {type.description}
                                    </p>

                                    {/* Features */}
                                    <ul className="space-y-3 mb-8">
                                        {type.features.map((feature, featureIndex) => (
                                            <li key={featureIndex} className="flex items-start text-sm text-gray-700">
                                                <CheckCircle className={`w-5 h-5 mr-3 flex-shrink-0 ${isHighlighted ? 'text-brand-primary' : 'text-brand-secondary'
                                                    }`} />
                                                <span>{feature}</span>
                                            </li>
                                        ))}
                                    </ul>

                                    {/* Action Buttons */}
                                    <div className="space-y-3">
                                        <a
                                            href={type.registerPath}
                                            className={`w-full flex items-center justify-center gap-2 px-6 py-3 font-bold rounded-xl shadow-md hover:shadow-lg transition-all duration-300 ${isHighlighted
                                                ? 'bg-brand-primary text-black hover:bg-brand-primary/90'
                                                : 'bg-brand-secondary text-white hover:bg-brand-secondary/90'
                                                }`}
                                        >
                                            <span>Rejoindre</span>
                                            <ArrowRight className="w-4 h-4" />
                                        </a>

                                        <a
                                            href={type.loginPath}
                                            className="w-full flex items-center justify-center gap-2 px-6 py-3 bg-white border-2 border-gray-200 text-gray-700 font-medium rounded-xl hover:border-brand-secondary hover:text-brand-secondary transition-all duration-300"
                                        >
                                            <LogIn className="w-4 h-4" />
                                            <span>Se connecter</span>
                                        </a>
                                    </div>
                                </motion.div>
                            );
                        })}
                    </motion.div>

                    {/* Bottom Info Card */}
                    <motion.div
                        initial={{ opacity: 0, y: 30 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ delay: 0.6, duration: 0.5 }}
                        className="max-w-3xl mx-auto"
                    >
                        <div className="bg-gradient-to-br from-brand-secondary to-brand-secondary/90 rounded-3xl p-10 shadow-xl relative overflow-hidden">
                            <div className="absolute top-0 right-0 w-64 h-64 bg-brand-primary/10 rounded-full translate-x-1/3 -translate-y-1/3 blur-3xl"></div>

                            <div className="relative z-10 text-center">
                                <h3 className="text-2xl font-bold text-white mb-4">
                                    Besoin d'aide pour choisir ?
                                </h3>
                                <p className="text-gray-100 mb-8 leading-relaxed">
                                    Chaque profil offre des fonctionnalités adaptées à votre rôle dans l'écosystème entrepreneurial. N'hésitez pas à nous contacter si vous avez des questions.
                                </p>
                                <a
                                    href="/#contact"
                                    className="inline-flex items-center gap-2 px-8 py-4 bg-brand-primary text-black font-bold rounded-xl hover:bg-brand-primary/90 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-105"
                                >
                                    <span>Nous contacter</span>
                                    <ArrowRight className="w-5 h-5" />
                                </a>
                            </div>
                        </div>
                    </motion.div>
                </div>
            </section>

            <Footer />
        </div>
    );
}
