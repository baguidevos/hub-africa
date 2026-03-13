import { motion } from 'framer-motion';
import { Star } from 'lucide-react';
import { useRef, useEffect, useState, useMemo } from 'react';
import { useInView } from 'framer-motion';
import { Link } from '@inertiajs/react';
import AppBar from './AppBar';
import Projects from './Projects';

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

export default function LandingPage() {
    const fadeInUp = {
        initial: { opacity: 0, y: 20 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 0.6 }
    };

    const stagger = {
        animate: {
            transition: {
                staggerChildren: 0.1
            }
        }
    };

    // Images of black people
    const avatars = useMemo(() => [
        { src: "https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=150&q=80", size: "w-32 h-32", top: "10%", right: "20%" },
        { src: "https://images.unsplash.com/photo-1506277886164-e25aa3f4ef7f?auto=format&fit=crop&w=150&q=80", size: "w-36 h-36", top: "30%", right: "5%" },
        { src: "https://images.unsplash.com/photo-1572561300743-2dd367ed0c9a?auto=format&fit=crop&w=150&q=80", size: "w-28 h-28", top: "50%", right: "25%" },

        { src: "https://images.unsplash.com/photo-1589156280159-27698a70f29e?auto=format&fit=crop&w=150&q=80", size: "w-28 h-28", top: "80%", right: "30%" },
        { src: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80", size: "w-32 h-32", top: "15%", right: "60%" },
        { src: "https://images.unsplash.com/photo-1531384441138-2736e62e0919?auto=format&fit=crop&w=150&q=80", size: "w-36 h-36", top: "40%", right: "50%" },
    ], []);

    return (
        <div className="min-h-screen bg-gray-50 font-sans overflow-x-hidden">
            <AppBar />

            <main id="hero" className="flex items-center min-h-screen pt-16">
                <div className="max-w-7xl mx-auto px-6 lg:px-12 py-12 w-full">
                    <div className="flex flex-col lg:flex-row items-center gap-12 min-h-[500px]">
                        {/* Left Content */}
                        <motion.div
                            initial="initial"
                            animate="animate"
                            variants={stagger}
                            className="flex-1 text-left space-y-8 z-10"
                        >
                            {/* Headline */}
                            <motion.h1
                                variants={fadeInUp}
                                className="text-4xl lg:text-6xl font-bold text-gray-900 tracking-tighter"
                            >
                                Ecosystème africain{' '}
                                <span className="text-brand-primary">entrepreneurial</span>
                                {' '}
                                <span className="text-brand-secondary">riche et dynamique</span>
                            </motion.h1>

                            {/* Subtitle */}
                            <motion.p
                                variants={fadeInUp}
                                className="text-lg text-gray-600 max-w-xl leading-relaxed"
                            >
                                Hub-Africa <span className="font-medium text-brand-secondary">unifie</span> l'écosystème <span className="font-medium text-brand-secondary">entrepreneurial</span> du Togo et met en relation
                                <span className="font-medium text-brand-secondary"> structures d'accompagnement, entrepreneurs, coachs et partenaires</span> pour
                                créer un réseau dynamique d'innovation.
                            </motion.p>

                            {/* CTA Buttons (Replacing Search Bar) */}
                            <motion.div
                                variants={fadeInUp}
                                className="flex flex-col sm:flex-row gap-4 pt-4"
                            >
                                <motion.div
                                    whileHover={{ scale: 1.05 }}
                                    whileTap={{ scale: 0.95 }}
                                    className="flex"
                                >
                                    <Link
                                        href="/account-type-selection"
                                        className="bg-brand-primary text-black px-8 py-4 font-bold hover:bg-brand-primary/90 transition-all duration-300 shadow-lg hover:shadow-2xl rounded-xl flex items-center justify-center gap-3 group w-full"
                                    >
                                        <span>Démarrer mon projet avec Hub-Africa</span>
                                        <svg className="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </Link>
                                </motion.div>
                            </motion.div>

                            {/* Stats (New Design Layout) */}
                            <motion.div variants={fadeInUp} className="flex flex-wrap items-center gap-8 pt-8">
                                <div className="flex items-center gap-8 border-l-4 border-brand-primary pl-4">
                                    <div>
                                        <span className="block text-xl font-bold text-gray-900">
                                            <AnimatedCounter end={50} duration={2.5} />+
                                        </span>
                                        <span className="text-sm text-gray-500">Projets accompagnés</span>
                                    </div>

                                    <div className="h-8 w-px bg-gray-300 mx-2 hidden sm:block"></div>
                                    <div>
                                        <span className="block text-xl font-bold text-gray-900">
                                            <AnimatedCounter end={100} duration={2.0} />%
                                        </span>
                                        <span className="text-sm text-gray-500">Gratuit</span>
                                    </div>
                                </div>
                            </motion.div>
                        </motion.div>

                        {/* Right Visuals - Floating Bubbles */}
                        <div className="flex-1 relative h-[600px] w-full hidden lg:block">
                            {avatars.map((avatar, index) => (
                                <motion.div
                                    key={index}
                                    className={`absolute rounded-full overflow-hidden border-4 border-white shadow-xl ${avatar.size}`}
                                    style={{ top: avatar.top, right: avatar.right }}
                                    initial={{ opacity: 0, scale: 0 }}
                                    animate={{ opacity: 1, scale: 1 }}
                                    transition={{
                                        delay: 0.2 + index * 0.1,
                                        duration: 0.5,
                                        type: "spring"
                                    }}
                                    whileHover={{ scale: 1.1 }}
                                >
                                    <img src={avatar.src} alt="Entrepreneur" className="w-full h-full object-cover" />
                                </motion.div>
                            ))}

                            {/* Decorative circles/lines */}
                            <svg className="absolute inset-0 w-full h-full pointer-events-none -z-10 opacity-20">
                                <circle cx="80%" cy="40%" r="150" stroke="#F8B81D" strokeWidth="1" fill="none" strokeDasharray="10 10" />
                                <circle cx="70%" cy="60%" r="100" stroke="#F8B81D" strokeWidth="1" fill="none" strokeDasharray="5 5" />
                            </svg>
                        </div>
                    </div>
                </div>
            </main>

        </div>
    );
}