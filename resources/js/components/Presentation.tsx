import Events from './Events';
import Programmes from './Programmes';
import CTA from './CTA';
import SupportStructures from './SupportStructures';
import Projects from './Projects';
import Testimonials from './Testimonials';
import Mission from './Mission';
import FAQ from './FAQ';
import Partners from './Partners';
import Articles from './Articles';
import Contact from './Contact';
import Footer from './Footer';

interface PresentationProps {
    mail: any;
    projets: any[];
    events: any[];
    saes: any[];
    articles: any[];
    programmes?: any[];
}

export default function Presentation({ projets, events, saes, articles, mail, programmes = [] }: PresentationProps) {
    return (
        <div className="min-h-screen bg-white">
            {/* Mission Section */}
            <Mission />

            {/* Programmes Section */}
            {programmes && programmes.length > 0 && (
                <div id="programmes">
                    <Programmes programmes={programmes} />
                </div>
            )}

            {/* Events Section */}
            <div id="events">
                <Events events={events} />
            </div>

            {/* Projects Section */}
            <div id="projects">
                <Projects projects={projets} />
            </div>

            {/* Support Structures Section */}
            <div id="structures">
                <SupportStructures saes={saes} />
            </div>

            {/* Testimonials Section */}
            <Testimonials />

            {/* FAQ Section */}
            <FAQ />

            {/* Partners Section */}
            <Partners />

            {/* Articles Section */}
            <div id="articles">
                <Articles articles={articles} />
            </div>

            {/* CTA Section */}
            <CTA />

            {/* Contact Section */}
            <div id="contact">
                <Contact />
            </div>

            {/* Footer */}
            <Footer mail={mail} />
        </div>
    );
}