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

export default function Presentation() {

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
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes drift {
            0% { transform: translateX(0px) translateY(0px); }
            25% { transform: translateX(10px) translateY(-5px); }
            50% { transform: translateX(-5px) translateY(10px); }
            75% { transform: translateX(-10px) translateY(-5px); }
            100% { transform: translateX(0px) translateY(0px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        .image-container {
            animation: zoom-pulse 8s ease-in-out infinite;
        }
        
        .floating-element {
            animation: drift 6s ease-in-out infinite;
        }
        
        .shimmer-effect {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }
    `;
    
    return (
        <div className="min-h-screen bg-white font-poppins">
            <style dangerouslySetInnerHTML={{ __html: animationStyles }} />
            
            {/* Modern App Bar */}
            <AppBar />

            {/* Hero Section avec style split-screen exact */}
            <main className="min-h-screen flex flex-col lg:flex-row">
                {/* Left Side - Content */}
                <div className="flex-1 bg-white flex flex-col justify-center px-8 lg:px-16 py-12 lg:py-24">
                    <div className="max-w-xl">
                
                        
                        {/* Green Banner with diagonal design */}
                        <div className="mb-8">
                            <div className="relative inline-flex items-center h-12 bg-lime-400 overflow-hidden">
                                {/* Left section - ONLINE */}
                                <div className="flex items-center justify-center px-6 py-3 bg-lime-400 h-full">
                                    <span className="text-black font-semibold text-sm uppercase tracking-wide">
                                        ONLINE
                                    </span>
                                </div>
                                
                                {/* Right section with diagonal cut */}
                                <div className="relative flex items-center justify-center px-6 py-3 bg-lime-400 h-full">
                                    {/* Diagonal cut effect */}
                                    <div className="absolute left-0 top-0 w-0 h-0 border-l-8 border-l-lime-400 border-t-12 border-t-transparent border-b-12 border-b-transparent"></div>
                                    
                                    <span className="text-black font-bold text-sm ml-4">
                                        Digital Plus<sup className="text-xs">⁺</sup> Programs
                                    </span>
                                </div>
                            </div>
                        </div>

                        {/* Main Content */}
                        <div className="space-y-8">
                            {/* Titre principal */}
                            <h1 className="text-4xl lg:text-5xl xl:text-6xl font-bold text-black leading-tight">
                                Nous créons<br />
                                des opportunités<br />
                                pour:
                            </h1>
                            
                            {/* Sous-titre */}
                            <h2 className="text-xl lg:text-2xl text-black font-normal">
                                Accompagnement entrepreneurial
                            </h2>

                            {/* Action Buttons */}
                            <div className="space-y-4">
                                <a href="#structures" className="w-full max-w-md flex items-center justify-center px-6 py-4 border-2 border-lime-400 text-black font-medium text-sm uppercase tracking-wide hover:bg-lime-400 hover:text-black transition-all duration-300 group">
                                    <svg className="w-5 h-5 mr-3 group-hover:text-black" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clipRule="evenodd" />
                                    </svg>
                                    DÉCOUVRIR SAE
                                </a>

                                <a href="/account-type-selection" className="w-full max-w-md flex items-center justify-center px-6 py-4 border-2 border-lime-400 text-black font-medium text-sm uppercase tracking-wide hover:bg-lime-400 hover:text-black transition-all duration-300 group">
                                    <svg className="w-5 h-5 mr-3 group-hover:text-black" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z" />
                                    </svg>
                                    REJOINDRE COMME ENTREPRENEUR
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Right Side - Image with Overlays */}
                <div className="flex-1 relative min-h-96 lg:min-h-screen overflow-hidden">
                    {/* Main Image Container */}
                    <div className="relative w-full h-full group image-container">
                        <img 
                            src="/images/co-working.jpg" 
                            alt="Co-working space" 
                            className="w-full h-full object-cover transition-all duration-700 ease-out group-hover:scale-110 group-hover:rotate-1"
                        />
                        
                        {/* Shimmer Effect */}
                        <div className="absolute inset-0 shimmer-effect opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        {/* Overlay Effects */}
                        <div className="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        {/* Floating Elements */}
                        <div className="absolute top-8 right-8 w-16 h-16 bg-lime-400/20 rounded-full animate-pulse group-hover:animate-bounce floating-element"></div>
                        <div className="absolute bottom-12 left-8 w-12 h-12 bg-white/30 rounded-full animate-ping group-hover:animate-pulse floating-element"></div>
                        
                        {/* Animated Border */}
                        <div className="absolute inset-0 border-4 border-lime-400/0 group-hover:border-lime-400/50 transition-all duration-500 rounded-lg"></div>
                        
                        {/* Parallax Elements */}
                        <div className="absolute top-1/4 left-1/4 w-8 h-8 bg-lime-400 transform -translate-x-1/2 -translate-y-1/2 opacity-60 group-hover:opacity-100 group-hover:scale-150 transition-all duration-700 floating-element"></div>
                        <div className="absolute bottom-1/3 right-1/3 w-6 h-6 bg-white transform translate-x-1/2 translate-y-1/2 opacity-40 group-hover:opacity-80 group-hover:scale-125 transition-all duration-700 floating-element"></div>
                        
                        {/* Interactive Hover Effects */}
                        <div className="absolute inset-0 bg-gradient-to-br from-lime-400/0 via-transparent to-lime-400/0 opacity-0 group-hover:opacity-20 transition-opacity duration-700"></div>
                        
                        {/* Floating Text Overlay */}
                        <div className="absolute bottom-8 left-8 text-white opacity-0 group-hover:opacity-100 transition-all duration-500 transform translate-y-4 group-hover:translate-y-0">
                            <p className="text-sm font-medium bg-black/50 px-3 py-1 rounded-full backdrop-blur-sm">
                                Espace collaboratif
                            </p>
                        </div>
                        
                        {/* Additional Interactive Elements */}
                        <div className="absolute top-1/2 left-1/2 w-4 h-4 bg-lime-400/60 rounded-full opacity-0 group-hover:opacity-100 group-hover:scale-200 transition-all duration-1000 transform -translate-x-1/2 -translate-y-1/2"></div>
                    </div>
                    
                    {/* Additional Animation Layers */}
                    <div className="absolute inset-0 pointer-events-none">
                        {/* Moving Particles */}
                        <div className="absolute top-1/2 left-1/4 w-2 h-2 bg-lime-400 rounded-full animate-ping opacity-30" style={{ animationDelay: '0s', animationDuration: '3s' }}></div>
                        <div className="absolute top-1/3 right-1/4 w-1 h-1 bg-white rounded-full animate-ping opacity-50" style={{ animationDelay: '1s', animationDuration: '4s' }}></div>
                        <div className="absolute bottom-1/4 left-1/3 w-1.5 h-1.5 bg-lime-400 rounded-full animate-ping opacity-40" style={{ animationDelay: '2s', animationDuration: '2.5s' }}></div>
                    </div>
                </div>
            </main>

            {/* Rest of the content sections */}
            <div className="bg-white">
                {/* Events Section */}
                <div id="events">
                    <Events />
                </div>

                {/* CTA Section */}
                <CTA />

                {/* Tools Section */}
                <div id="tools">
                    <ToolsSection />
                </div>

                {/* Support Structures Section */}
                <div id="structures">
                    <SupportStructures />
                </div>

                {/* Projects Section */}
                <div id="projects">
                    <Projects />
                </div>

                {/* Testimonials Section */}
                <Testimonials />

                {/* Mission Section */}
                <Mission />

                {/* FAQ Section */}
                <FAQ />

                {/* Partners Section */}
                <Partners />

                {/* Articles Section */}
                <Articles />

                {/* Contact Section */}
                <div id="contact">
                    <Contact />
                </div>

                {/* Footer */}
                <Footer />
            </div>
        </div>
    );
}