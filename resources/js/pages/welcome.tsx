import { Head } from '@inertiajs/react';
import LandingPage from '@/components/LandingPage';
import Presentation from '@/components/Presentation';

interface WelcomeProps {
    mail: string;
    projets: any[];
    events: any[];
    saes: any[];
    articles: any[];
    programmes?: any[];
}

export default function Welcome({ projets, events, saes, articles, mail, programmes = [] }: WelcomeProps) {
    return (
        <>
            <Head title="Bienvenue">
                <link rel="preconnect" href="https://fonts.googleapis.com" />
                <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
                <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet" />
            </Head>

            {/* Landing Page avec Hero Section */}
            <LandingPage />

            {/* Sections de contenu */}
            <Presentation
                mail={mail}
                projets={projets}
                events={events}
                saes={saes}
                articles={articles}
                programmes={programmes}
            />
        </>
    );
}
