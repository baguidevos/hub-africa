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
import { motion } from 'framer-motion';

export default function Presentation() {
    // Variantes d'animation Framer Motion avec blur
    const fadeInUp = {
        initial: { opacity: 0, y: 60, filter: 'blur(20px)' },
        animate: { opacity: 1, y: 0, filter: 'blur(0px)' },
        transition: { duration: 0.8, ease: 'linear' }
    };


    const staggerContainer = {
        animate: {
            transition: {
                staggerChildren: 0.2
            }
        }
    };

    // Animations maintenant gérées par Framer Motion
    const animationStyles = `
        .rotating-text {
            transition: all 0.5s ease-in-out;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes zoom-pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        @keyframes drift {
            0%, 100% { transform: translateX(0px) translateY(0px); }
            25% { transform: translateX(10px) translateY(-10px); }
            50% { transform: translateX(-5px) translateY(5px); }
            75% { transform: translateX(-10px) translateY(-5px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .floating-element {
            animation: float 6s ease-in-out infinite;
        }
        
        .spin-slow {
            animation: spin-slow 20s linear infinite;
        }
        
        .zoom-pulse {
            animation: zoom-pulse 4s ease-in-out infinite;
        }
        
        .drift {
            animation: drift 8s ease-in-out infinite;
        }
        
        .shimmer-effect {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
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
            transition: left 0.5s;
        }
        
        .image-container:hover::before {
            left: 100%;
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
                            variants={fadeInUp}
                            className="inline-flex items-center bg-white text-gray-800 px-8 py-3 rounded-2xl text-sm font-medium shadow-[0_8px_32px_rgba(0,0,0,0.12)] shadow-[0_4px_16px_rgba(0,0,0,0.08)] border border-gray-200/50"
                        >
                            <svg className="w-4 h-4 text-gray-800 mr-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <span className="font-bold">Plateforme d'Accompagnement</span>
                            <div className="ml-3 bg-lime-400 text-black px-3 py-1 rounded-lg text-sm font-light italic shadow-[0_2px_8px_rgba(0,0,0,0.06)] border border-lime-300/30">
                                Entrepreneurial
                            </div>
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
                                whileHover={{ scale: 1.05 }}
                                whileTap={{ scale: 0.95 }}
                                onClick={() => window.location.href = '/account-type-selection'}
                                className="bg-lime-400 text-black px-8 py-3  font-semibold hover:bg-lime-500 transition-colors shadow-lg"
                            >
                                
                                Démarrer mon projet
                            </motion.button>
                            <motion.button
                                whileHover={{ scale: 1.05 }}
                                whileTap={{ scale: 0.95 }}
                                onClick={() => document.getElementById('tools-section')?.scrollIntoView({ behavior: 'smooth' })}
                                className="bg-gray-100 text-gray-700 px-8 py-3  font-semibold border hover:text-black transition-colors"
                            >
                                Découvrir nos outils
                            </motion.button>
                </motion.div>

                        {/* Stats */}
                <motion.div 
                            variants={fadeInUp}
                            className="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 max-w-4xl mx-auto"
                        >
                            <div className="text-center">
                                <div className="text-2xl font-bold text-lime-600 mb-2">50+</div>
                                <div className="text-gray-600">Projets accompagnés</div>
                        </div>
                            <div className="text-center">
                                <div className="text-2xl font-bold text-lime-600 mb-2">15</div>
                                <div className="text-gray-600">Outils disponibles</div>
                    </div>
                            <div className="text-center">
                                <div className="text-2xl font-bold text-lime-600 mb-2">100%</div>
                                <div className="text-gray-600">Gratuit</div>
                    </div>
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