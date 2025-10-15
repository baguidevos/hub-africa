import Events from './Events';
import CTA from './CTA';
import ToolsSection from './ToolsSection';
import SupportStructures from './SupportStructures';
import Projects from './Projects';
import Testimonials from './Testimonials';
import Mission from './Mission';
import FAQ from './FAQ';
import Partners from './Partners';
import Articles from './Articles';
import Contact from './Contact';
import Footer from './Footer';
import AppBar from './AppBar';
import { motion, useInView } from 'framer-motion';
import { useRef, useEffect, useState } from 'react';

// Composant de compteur animé
const AnimatedCounter = ({ end, duration = 2 }: { end: number, duration?: number }) => {
    const [count, setCount] = useState(0);
    const ref = useRef(null);
    const isInView = useInView(ref, { once: true });

    useEffect(() => {
        if (isInView) {
            let startTime: number;
            const animate = (currentTime: number) => {
                if (!startTime) startTime = currentTime;
                const progress = Math.min((currentTime - startTime) / (duration * 1000), 1);
                
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                setCount(Math.floor(easeOutQuart * end));
                
                if (progress < 1) {
                    requestAnimationFrame(animate);
                }
            };
            requestAnimationFrame(animate);
        }
    }, [isInView, end, duration]);

    return <span ref={ref}>{count}</span>;
};

export default function Presentation() {
    // Variantes d'animation Framer Motion avec animations linéaires fluides
    const fadeInUp = {
        initial: { opacity: 0, y: 40, scale: 0.95 },
        animate: { opacity: 1, y: 0, scale: 1 },
        transition: { duration: 1.2,  }
    };

    const fadeInLeft = {
        initial: { opacity: 0, x: -40 },
        animate: { opacity: 1, x: 0 },
        transition: { duration: 1.0,}
    };

    const fadeInRight = {
        initial: { opacity: 0, x: 40 },
        animate: { opacity: 1, x: 0 },
        transition: { duration: 1.0, }
    };

    const scaleIn = {
        initial: { opacity: 0, scale: 0.8 },
        animate: { opacity: 1, scale: 1 },
        transition: { duration: 1.0,  }
    };

    const staggerContainer = {
        animate: {
            transition: {
                staggerChildren: 0.15,
                delayChildren: 0.1
            }
        }
    };

    // Animations linéaires fluides
    const animationStyles = `
        .rotating-text {
            transition: all 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes zoom-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.03); }
        }
        
        @keyframes drift {
            0%, 100% { transform: translateX(0px) translateY(0px); }
            25% { transform: translateX(8px) translateY(-8px); }
            50% { transform: translateX(-4px) translateY(4px); }
            75% { transform: translateX(-8px) translateY(-4px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        @keyframes fadeInScale {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }
        
        @keyframes slideInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .floating-element {
            animation: float 8s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
        }
        
        .spin-slow {
            animation: spin-slow 25s linear infinite;
        }
        
        .zoom-pulse {
            animation: zoom-pulse 6s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
        }
        
        .drift {
            animation: drift 10s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
        }
        
        .shimmer-effect {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 3s cubic-bezier(0.25, 0.46, 0.45, 0.94) infinite;
        }
        
        .fade-in-scale {
            animation: fadeInScale 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .slide-in-up {
            animation: slideInUp 1.0s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .image-container {
            position: relative;
            overflow: hidden;
        }
        
        .image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .image-container:hover::before {
            left: 100%;
        }
        
        /* Animations linéaires pour les statistiques */
        .stat-number {
            animation: slideInUp 1.0s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        .stat-label {
            animation: slideInUp 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
    `;
    
    return (
        <div className="min-h-screen bg-white">
            <style>{animationStyles}</style>
            
            {/* AppBar */}
            <AppBar />

            {/* Hero Section */}
            <section id="hero" className="relative min-h-screen flex items-center justify-center overflow-hidden bg-white">
                {/* Background decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-20 left-10 w-32 h-32 rounded-full floating-element" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                    <div className="absolute top-40 right-20 w-24 h-24 rounded-full drift" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                    <div className="absolute bottom-20 left-1/4 w-40 h-40 rounded-full zoom-pulse" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                    <div className="absolute bottom-40 right-1/3 w-28 h-28 rounded-full floating-element" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                </div>

                <div className="relative z-10 max-w-7xl mx-auto px-6 lg:px-16 text-center">
                <motion.div 
                    variants={staggerContainer}
                    initial="initial"
                    animate="animate"
                        className="space-y-8"
                    >
                        {/* Badge */}
                        <motion.div
                            variants={scaleIn}
                            className="inline-flex items-center bg-white text-gray-800 px-8 py-3 rounded-2xl text-sm font-medium shadow-[0_8px_32px_rgba(0,0,0,0.12)] shadow-[0_4px_16px_rgba(0,0,0,0.08)] border border-gray-200/50"
                        >
                            <svg className="w-4 h-4 text-gray-800 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span className="font-bold">Plateforme d'Accompagnement</span>
                            <motion.div 
                                variants={fadeInRight}
                                className="ml-3 bg-lime-400 text-black px-3 py-1 rounded-lg text-sm font-light italic shadow-[0_2px_8px_rgba(0,0,0,0.06)] border border-lime-300/30"
                            >
                                Entrepreneurial
                            </motion.div>
                        </motion.div>

                        {/* Main Headline */}
                            <motion.h1 
                            variants={fadeInUp}
                            className="text-3xl lg:text-5xl font-poppins-bold text-gray-900 leading-tight"
                        >
                            Transformez votre{' '}
                            <span className="text-lime-600">idée</span>
                            <br />
                            en <span className="text-lime-600">projet rentable</span>
                        </motion.h1>

                        {/* Subtitle */}
                        <motion.p
                            variants={fadeInUp}
                            className="lg:text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed"
                        >
                            Koworkers <span className="font-medium text-lime-600">unifie</span> l'écosystème <span className="font-medium text-lime-600">entrepreneurial</span> du Togo et met en relation 
                            <span className="font-medium text-lime-600"> structures d'accompagnement, entrepreneurs, coachs et partenaires</span> pour 
                            créer un réseau dynamique d'innovation.
                        </motion.p>

                        {/* Togo Badge */}
                        <motion.div
                            variants={fadeInUp}
                            className="flex items-center justify-start bg-white text-gray-800 pl-2 pr-10 py-2 rounded-full text-sm font-medium shadow-[0_4px_16px_rgba(0,0,0,0.08)] border border-gray-200/50 w-fit mx-auto"
                        >
                            {/* Togo Flag */}
                            <img 
                                src="https://vectorflags.s3.amazonaws.com/flags/tg-circle-01.png" 
                                alt="Drapeau du Togo" 
                                className="w-6 h-6 mr-3 rounded-full object-cover flex-shrink-0"
                            />
                            <span className="font-bold text-gray-900">Togo</span>
                        </motion.div>

                        {/* CTA Buttons */}
                        <motion.div
                            variants={fadeInUp}
                            className="flex flex-col sm:flex-row gap-4 justify-center items-center"
                        >
                            <motion.button
                                variants={fadeInLeft}
                                whileHover={{ 
                                    scale: 1.05,
                                    transition: { duration: 0.2, ease: [0.25, 0.46, 0.45, 0.94] }
                                }}
                                whileTap={{ 
                                    scale: 0.95,
                                    transition: { duration: 0.1, ease: [0.25, 0.46, 0.45, 0.94] }
                                }}
                                onClick={() => window.location.href = '/account-type-selection'}
                                className="bg-lime-400 text-black px-8 py-3 font-semibold hover:bg-lime-500 transition-all duration-300 shadow-lg hover:shadow-xl"
                            >
                                Démarrer mon projet
                            </motion.button>
                            <motion.button
                                variants={fadeInRight}
                                whileHover={{ 
                                    scale: 1.05,
                                    transition: { duration: 0.2, ease: [0.25, 0.46, 0.45, 0.94] }
                                }}
                                whileTap={{ 
                                    scale: 0.95,
                                    transition: { duration: 0.1, ease: [0.25, 0.46, 0.45, 0.94] }
                                }}
                                onClick={() => document.getElementById('tools')?.scrollIntoView({ behavior: 'smooth' })}
                                className="bg-gray-100 text-gray-700 px-8 py-3 font-semibold border hover:text-black hover:bg-gray-200 transition-all duration-300"
                            >
                                Découvrir nos outils
                            </motion.button>
                        </motion.div>

                        {/* Stats */}
                        <motion.div 
                            variants={fadeInUp}
                            className="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 max-w-4xl mx-auto"
                        >
                            <motion.div 
                                variants={scaleIn}
                                className="text-center"
                            >
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-2xl font-bold text-lime-600 mb-2 stat-number"
                                >
                                    <AnimatedCounter end={50} duration={2.5} />+
                                </motion.div>
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-gray-600 stat-label"
                                >
                                    Projets accompagnés
                                </motion.div>
                            </motion.div>
                            <motion.div 
                                variants={scaleIn}
                                className="text-center"
                            >
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-2xl font-bold text-lime-600 mb-2 stat-number"
                                >
                                    <AnimatedCounter end={15} duration={2.0} />
                                </motion.div>
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-gray-600 stat-label"
                                >
                                    Outils disponibles
                                </motion.div>
                            </motion.div>
                            <motion.div 
                                variants={scaleIn}
                                className="text-center"
                            >
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-2xl font-bold text-lime-600 mb-2 stat-number"
                                >
                                    <AnimatedCounter end={100} duration={2.0} />%
                                </motion.div>
                                <motion.div 
                                    variants={fadeInUp}
                                    className="text-gray-600 stat-label"
                                >
                                    Gratuit
                                </motion.div>
                            </motion.div>
                        </motion.div>
                    </motion.div>
                </div>

                {/* Floating elements */}
                <div className="absolute top-1/4 left-10 w-16 h-16 rounded-full floating-element" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                <div className="absolute top-1/3 right-16 w-12 h-12 rounded-full drift" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
                <div className="absolute bottom-1/4 left-20 w-20 h-20 rounded-full zoom-pulse" style={{ backgroundColor: '#F8B81D', opacity: 0.05 }}></div>
            </section>

                {/* Mission Section */}
                    <Mission />

                {/* Events Section */}
                    <div id="events">
                        <Events />
                    </div>

                {/* Tools Section */}
                    <div id="tools">
                        <ToolsSection />
                    </div>

            {/* Projects Section */}
            <div id="projects">
                <Projects />
            </div>

                {/* Support Structures Section */}
                    <div id="structures">
                        <SupportStructures />
                    </div>

                {/* Testimonials Section */}
                    <Testimonials />

                {/* FAQ Section */}
                    <FAQ />

                {/* Partners Section */}
                    <Partners />

                {/* Articles Section */}
                    <Articles />

            {/* CTA Section */}
            <CTA />

                {/* Contact Section */}
                    <div id="contact">
                        <Contact />
                    </div>

                {/* Footer */}
                    <Footer />
        </div>
    );
}