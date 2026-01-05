import React from 'react';
import { motion } from 'framer-motion';

export default function Mission() {
    const fadeInUp = {
        initial: { opacity: 0, y: 20 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 0.6 }
    };

    return (
        <section className="py-24 px-6 lg:px-16 relative bg-brand-primary overflow-hidden">
            <div className="max-w-7xl mx-auto relative z-10">
                <div className="grid lg:grid-cols-2 gap-16 items-center">
                    {/* Left Side - Hexagon Image */}
                    <motion.div
                        initial={{ opacity: 0, scale: 0.8 }}
                        whileInView={{ opacity: 1, scale: 1 }}
                        viewport={{ once: true }}
                        transition={{ duration: 0.8 }}
                        className="relative flex justify-center lg:justify-end"
                    >
                        <div className="relative w-[400px] h-[460px] md:w-[500px] md:h-[575px]">
                            <div
                                className="absolute inset-0 bg-gray-200"
                                style={{
                                    clipPath: 'polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%)',
                                    backgroundImage: 'url(https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80)',
                                    backgroundSize: 'cover',
                                    backgroundPosition: 'center',
                                    filter: 'grayscale(100%)'
                                }}
                            />
                        </div>
                    </motion.div>

                    {/* Right Side - Content */}
                    <div className="space-y-12">
                        <motion.h2
                            initial={{ opacity: 0, y: 20 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true }}
                            className="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight"
                        >
                            Transformer l'écosystème entrepreneurial
                        </motion.h2>

                        <div className="space-y-10">
                            {/* Item 1: Mission */}
                            <motion.div
                                initial={{ opacity: 0, x: 20 }}
                                whileInView={{ opacity: 1, x: 0 }}
                                viewport={{ once: true }}
                                transition={{ delay: 0.2 }}
                                className="flex gap-6"
                            >
                                <div className="flex-shrink-0">
                                    <div
                                        className="w-16 h-16 bg-white flex items-center justify-center shadow-sm"
                                        style={{ clipPath: 'polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%)' }}
                                    >
                                        <svg className="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 className="text-xl font-bold text-gray-900 mb-2">Notre Mission</h3>
                                    <p className="text-gray-800 leading-relaxed text-sm md:text-base">
                                        Renforcer les écosystèmes entrepreneuriaux et améliorer l'accès aux Services de Développement d'Entreprise pour les entreprises en phase de démarrage dirigées par des Femmes et des Jeunes.
                                    </p>
                                </div>
                            </motion.div>

                            {/* Item 2: Vision */}
                            <motion.div
                                initial={{ opacity: 0, x: 20 }}
                                whileInView={{ opacity: 1, x: 0 }}
                                viewport={{ once: true }}
                                transition={{ delay: 0.4 }}
                                className="flex gap-6"
                            >
                                <div className="flex-shrink-0">
                                    <div
                                        className="w-16 h-16 bg-white flex items-center justify-center shadow-sm"
                                        style={{ clipPath: 'polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%)' }}
                                    >
                                        <svg className="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 className="text-xl font-bold text-gray-900 mb-2">Notre Vision</h3>
                                    <p className="text-gray-800 leading-relaxed text-sm md:text-base">
                                        Partager les connaissances sur le développement de l'entrepreneuriat en Afrique et créer un hub de ressources accessible à tous les acteurs de l'écosystème.
                                    </p>
                                </div>
                            </motion.div>

                            {/* Item 3: Hub */}
                            <motion.div
                                initial={{ opacity: 0, x: 20 }}
                                whileInView={{ opacity: 1, x: 0 }}
                                viewport={{ once: true }}
                                transition={{ delay: 0.6 }}
                                className="flex gap-6"
                            >
                                <div className="flex-shrink-0">
                                    <div
                                        className="w-16 h-16 bg-white flex items-center justify-center shadow-sm"
                                        style={{ clipPath: 'polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%)' }}
                                    >
                                        <svg className="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                        </svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 className="text-xl font-bold text-gray-900 mb-2">Hub de Connaissances</h3>
                                    <p className="text-gray-800 leading-relaxed text-sm md:text-base">
                                        Améliorer l'efficacité et la durabilité des écosystèmes entrepreneuriaux en fournissant un accès aux leçons apprises et aux meilleures pratiques.
                                    </p>
                                </div>
                            </motion.div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}