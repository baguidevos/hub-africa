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

export default function Presentation() {
    return (
        <div className="min-h-screen bg-white">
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