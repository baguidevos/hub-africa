import React, { useState } from 'react';
import { Head, Link } from '@inertiajs/react';
import { motion } from 'framer-motion';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import { User, Building2, ArrowRight, TrendingUp } from 'lucide-react';

interface Projet {
    id: number;
    title: string;
    description: string;
    image: string;
    tag: string;
    progress: number;
    creator: {
        name: string;
        role: string;
        avatar: string | null;
    };
    sae: {
        id: number;
        nom: string;
        universite: string;
    } | null;
    created_at: string | null;
}

interface AllProjectsProps {
    projets: Projet[];
}

export default function AllProjects({ projets }: AllProjectsProps) {
    const [activeFilter, setActiveFilter] = useState('Tous');

    // Extraire tous les domaines uniques pour les filtres
    const domains = ['Tous', ...Array.from(new Set(projets.map(p => p.tag)))];

    // Filtrer les projets selon le filtre actif
    const filteredProjets = activeFilter === 'Tous'
        ? projets
        : projets.filter(projet => projet.tag === activeFilter);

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
            <Head title="Tous les Projets" />
            <AppBar showBackButton={false} />

            {/* Main Content */}
            <main className="pt-32 pb-20 px-6 lg:px-16 relative overflow-hidden">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden pointer-events-none">
                    <div className="absolute top-0 left-0 w-96 h-96 bg-brand-primary/10 rounded-full -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-96 h-96 bg-brand-secondary/10 rounded-full translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>

                <div className="max-w-7xl mx-auto relative z-10">
                    {/* Section header */}
                    <motion.div
                        initial="initial"
                        animate="animate"
                        variants={stagger}
                        className="text-center mb-16"
                    >
                        <motion.div variants={fadeInUp}>
                            <span className="inline-flex items-center px-4 py-2 bg-brand-primary/10 text-brand-secondary text-sm font-bold rounded-full mb-6 border border-brand-primary/20">
                                Projets innovants
                            </span>
                        </motion.div>
                        <motion.h1 variants={fadeInUp} className="text-4xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                            Découvrez nos <span className="text-brand-primary">projets</span>
                        </motion.h1>
                        <motion.p variants={fadeInUp} className="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                            Explorez l'ensemble des initiatives entrepreneuriales développées par notre communauté d'entrepreneurs.
                        </motion.p>
                    </motion.div>

                    {/* Filter tabs */}
                    <motion.div
                        initial={{ opacity: 0, y: 20 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ delay: 0.3 }}
                        className="flex flex-wrap justify-center gap-3 mb-16"
                    >
                        {domains.map((domain) => (
                            <button
                                key={domain}
                                onClick={() => setActiveFilter(domain)}
                                className={`px-6 py-2.5 text-sm font-bold rounded-xl transition-all duration-300 ${activeFilter === domain
                                    ? 'bg-brand-primary text-black shadow-lg scale-105'
                                    : 'bg-white text-gray-700 border-2 border-gray-200 hover:border-brand-primary hover:text-brand-secondary'
                                    }`}
                            >
                                {domain}
                            </button>
                        ))}
                    </motion.div>

                    {/* Projects grid */}
                    {filteredProjets.length > 0 ? (
                        <motion.div
                            initial="initial"
                            animate="animate"
                            variants={stagger}
                            className="grid md:grid-cols-2 lg:grid-cols-3 gap-8"
                        >
                            {filteredProjets.map((projet) => (
                                <motion.div
                                    key={projet.id}
                                    variants={fadeInUp}
                                    whileHover={{ y: -8 }}
                                    className="group bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:border-brand-primary/30 transition-all duration-300"
                                >
                                    {/* Image avec overlay */}
                                    <div className="relative h-56 overflow-hidden">
                                        <img
                                            src={projet.image}
                                            alt={projet.title}
                                            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                        />
                                        <div className="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>

                                        {/* Tag */}
                                        <div className="absolute top-4 left-4">
                                            <span className="inline-flex items-center px-3 py-1.5 text-xs font-bold bg-brand-secondary/90 text-white rounded-full backdrop-blur-sm">
                                                {projet.tag}
                                            </span>
                                        </div>

                                        {/* Progress */}
                                        <div className="absolute bottom-4 left-4 right-4">
                                            <div className="flex items-center justify-between text-white text-xs font-medium mb-2">
                                                <div className="flex items-center gap-1.5">
                                                    <TrendingUp className="w-3.5 h-3.5" />
                                                    <span>Progression</span>
                                                </div>
                                                <span className="font-bold">{projet.progress}%</span>
                                            </div>
                                            <div className="w-full bg-white/20 rounded-full h-1.5 overflow-hidden">
                                                <div
                                                    className="h-full bg-brand-primary rounded-full transition-all duration-500"
                                                    style={{ width: `${projet.progress}%` }}
                                                ></div>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Contenu */}
                                    <div className="p-6">
                                        {/* Titre */}
                                        <h3
                                            className="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-brand-secondary transition-colors"
                                            dangerouslySetInnerHTML={{ __html: projet.title }}
                                        />

                                        {/* Description */}
                                        <div
                                            className="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed"
                                            dangerouslySetInnerHTML={{ __html: projet.description }}
                                        />

                                        {/* Créateur */}
                                        <div className="flex items-center gap-3 mb-4 pb-4 border-b border-gray-100">
                                            <div className="w-10 h-10 bg-brand-secondary/10 rounded-full flex items-center justify-center text-brand-secondary">
                                                <User className="w-5 h-5" />
                                            </div>
                                            <div className="flex-1 min-w-0">
                                                <p className="text-sm font-bold text-gray-900 truncate">{projet.creator.name}</p>
                                                <p className="text-xs text-gray-500 truncate">{projet.creator.role}</p>
                                            </div>
                                        </div>

                                        {/* SAE info */}
                                        {projet.sae && (
                                            <div className="mb-4 p-3 bg-gray-50 rounded-xl border border-gray-100">
                                                <div className="flex items-center gap-2 text-xs text-gray-700">
                                                    <Building2 className="w-4 h-4 text-brand-secondary flex-shrink-0" />
                                                    <span className="truncate font-medium">{projet.sae.nom}</span>
                                                </div>
                                            </div>
                                        )}

                                        {/* Bouton */}
                                        <Link
                                            href={`/projet/${projet.id}`}
                                            className="w-full flex items-center justify-center gap-2 px-4 py-3 bg-gray-50 hover:bg-brand-primary text-gray-700 hover:text-black font-bold rounded-xl transition-all duration-300 group/btn"
                                        >
                                            <span>Voir le projet</span>
                                            <ArrowRight className="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" />
                                        </Link>
                                    </div>
                                </motion.div>
                            ))}
                        </motion.div>
                    ) : (
                        <motion.div
                            initial={{ opacity: 0, scale: 0.95 }}
                            animate={{ opacity: 1, scale: 1 }}
                            className="max-w-md mx-auto text-center py-20"
                        >
                            <div className="w-20 h-20 bg-brand-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                                <svg className="w-10 h-10 text-brand-secondary" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                </svg>
                            </div>
                            <h3 className="text-2xl font-bold text-gray-900 mb-3">Aucun projet trouvé</h3>
                            <p className="text-gray-600 leading-relaxed">
                                {activeFilter !== 'Tous'
                                    ? `Il n'y a pas encore de projets dans le domaine "${activeFilter}".`
                                    : "Il n'y a pas encore de projets développés par notre communauté."}
                            </p>
                        </motion.div>
                    )}

                    {/* Results count */}
                    {filteredProjets.length > 0 && (
                        <motion.div
                            initial={{ opacity: 0 }}
                            animate={{ opacity: 1 }}
                            transition={{ delay: 0.5 }}
                            className="mt-16 text-center"
                        >
                            <p className="text-gray-600 font-medium">
                                <span className="text-brand-secondary font-bold">{filteredProjets.length}</span> projet{filteredProjets.length > 1 ? 's' : ''}
                                {activeFilter !== 'Tous' && ` dans la catégorie "${activeFilter}"`}
                            </p>
                        </motion.div>
                    )}
                </div>
            </main>

            <Footer />
        </div>
    );
}
