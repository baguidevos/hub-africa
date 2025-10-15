import { useState, useEffect } from 'react';
import { Link } from '@inertiajs/react';
import AppBar from '@/components/AppBar';
import Footer from '@/components/Footer';

interface SaeDetailData {
    id: number;
    nom_sae: string;
    nom_universite: string;
    email_sae: string;
    logo: string;
    vision: string;
    mission: string;
    objectifs: string;
    services: string;
    description: string;
    type_saes: string[];
    entrepreneurs_count: number;
    programmes_count: number;
    projets: Array<{
        id: number;
        titre: string;
        description: string;
        domaine: string;
        etape: string;
        entrepreneur: string;
    }>;
}

interface SaeDetailPageProps {
    id: string;
}

const StatCard = ({ icon, value, label }: { icon: React.ReactNode, value: number, label: string }) => (
    <div className="bg-white border border-gray-200 p-6 text-center hover:shadow-lg transition-all duration-200">
        <div className="w-12 h-12 bg-lime-400/10 flex items-center justify-center mx-auto mb-4">
            {icon}
        </div>
        <div className="text-2xl font-poppins-bold text-gray-900 mb-2">{value}</div>
        <div className="text-gray-600 font-poppins-medium">{label}</div>
    </div>
);

const InfoCard = ({ title, content, icon }: { title: string, content: string, icon: React.ReactNode }) => (
    <div className="bg-white border border-gray-200 p-8 hover:shadow-lg transition-all duration-200">
        <div className="flex items-center mb-6">
            <div className="w-10 h-10 bg-lime-400/10 flex items-center justify-center mr-4">
                {icon}
            </div>
            <h3 className="text-xl font-poppins-bold text-gray-900">{title}</h3>
        </div>
        <div 
            className="text-gray-700 leading-relaxed"
            dangerouslySetInnerHTML={{ __html: content }}
        />
    </div>
);

const ProjectCard = ({ projet }: { projet: SaeDetailData['projets'][0] }) => (
    <div className="group bg-white border border-gray-200 hover:shadow-lg transition-all duration-200">
        <div className="p-6">
            <div className="flex items-start justify-between mb-4">
                <div className="flex-1">
                    <h4 className="text-lg font-poppins-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-lime-600 transition-colors">
                        {projet.titre}
                    </h4>
                    <p className="text-sm text-gray-500 mb-3">{projet.domaine}</p>
                </div>
                <div className="flex items-center">
                    <div className="w-2 h-2 bg-lime-400 mr-2"></div>
                    <span className="text-xs text-gray-600">{projet.etape}</span>
                </div>
            </div>
            
            <div 
                className="text-gray-600 mb-4 line-clamp-3 leading-relaxed text-sm"
                dangerouslySetInnerHTML={{ __html: projet.description }}
            />
            
            <div className="flex items-center justify-between mb-4">
                <div className="flex items-center">
                    <div className="w-8 h-8 bg-gray-100 flex items-center justify-center mr-3">
                        <svg className="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                    <div>
                        <p className="font-poppins-medium text-gray-900 text-sm">{projet.entrepreneur}</p>
                        <p className="text-xs text-gray-500">Entrepreneur</p>
                    </div>
                </div>
            </div>
            
            <Link 
                href={`/projet/${projet.id}`}
                className="w-full block text-center py-2 bg-gray-50 hover:bg-lime-400 text-gray-700 hover:text-black font-poppins-medium text-sm transition-all duration-200"
            >
                Voir le projet
            </Link>
        </div>
    </div>
);

export default function SaeDetailPage({ id }: SaeDetailPageProps) {
    const [sae, setSae] = useState<SaeDetailData | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        const fetchSaeDetail = async () => {
            try {
                const response = await fetch(`/api/saes/${id}`);
                
                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des détails du SAE');
                }
                
                const data = await response.json();
                setSae(data);
            } catch (err) {
                setError(err instanceof Error ? err.message : 'Une erreur est survenue');
            } finally {
                setLoading(false);
            }
        };

        if (id) {
            fetchSaeDetail();
        }
    }, [id]);

    return (
        <div className="min-h-screen bg-white font-poppins">
            {/* App Bar */}
            <AppBar />

            {loading ? (
                <div className="pt-24 pb-16">
                    <div className="max-w-7xl mx-auto px-6 lg:px-16">
                        <div className="animate-pulse">
                            {/* Header Skeleton */}
                            <div className="text-center mb-16">
                                <div className="w-24 h-24 bg-gray-200 mx-auto mb-6"></div>
                                <div className="h-8 bg-gray-200 mb-4 w-2/3 mx-auto"></div>
                                <div className="h-4 bg-gray-200 mb-8 w-1/3 mx-auto"></div>
                                <div className="grid grid-cols-3 gap-8 max-w-2xl mx-auto">
                                    {[...Array(3)].map((_, i) => (
                                        <div key={i} className="h-24 bg-gray-200"></div>
                                    ))}
                                </div>
                            </div>
                            {/* Content Skeleton */}
                            <div className="grid lg:grid-cols-2 gap-8 mb-16">
                                {[...Array(4)].map((_, i) => (
                                    <div key={i} className="h-48 bg-gray-200"></div>
                                ))}
                            </div>
                            {/* Projects Skeleton */}
                            <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                                {[...Array(6)].map((_, i) => (
                                    <div key={i} className="h-64 bg-gray-200"></div>
                                ))}
                            </div>
                        </div>
                    </div>
                </div>
            ) : error || !sae ? (
                <div className="min-h-screen flex items-center justify-center pt-24">
                    <div className="text-center p-8 bg-white border border-gray-200 max-w-md mx-auto">
                        <div className="w-16 h-16 bg-red-100 flex items-center justify-center mx-auto mb-6">
                            <svg className="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 className="text-xl font-poppins-bold text-gray-900 mb-4">Erreur de chargement</h2>
                        <p className="text-red-600 mb-6">{error || "Les détails de la SAE n'ont pas pu être chargés."}</p>
                        <Link 
                            href="/account-type-selection"
                            className="inline-block px-6 py-3 bg-lime-400 text-black font-poppins-medium hover:bg-lime-600 transition-all duration-200"
                        >
                            Retour à l'accueil
                        </Link>
                    </div>
                </div>
            ) : (
                <>
                    {/* Hero Section */}
                    <div className="pt-24 pb-12 bg-gray-50">
                        <div className="max-w-7xl mx-auto px-6 lg:px-16">
                            <div className="text-center mb-12">
                                {/* Logo */}
                                <div className="w-20 h-20 bg-white border border-gray-200 mx-auto mb-4 p-3">
                                    <img 
                                        src={sae.logo} 
                                        alt={sae.nom_sae}
                                        className="w-full h-full object-contain"
                                    />
                                </div>
                                
                                {/* Badge */}
                                <div className="inline-block bg-lime-400 text-black px-3 py-1 font-poppins-medium text-sm mb-4">
                                    <svg className="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                                    </svg>
                                    SAE Certifiée
                                </div>
                                
                                {/* Titre et informations */}
                                <h1 className="text-3xl lg:text-4xl font-poppins-bold text-gray-900 mb-3">
                                    {sae.nom_sae}
                                </h1>
                                <p className="text-lg text-gray-600 mb-1 font-poppins-medium">{sae.nom_universite}</p>
                                <p className="text-gray-500 mb-6">{sae.email_sae}</p>
                            </div>
                            
                            {/* Stats cards */}
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-3xl mx-auto">
                                <StatCard 
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zM4 18v-4h3v4h2v-7.5c0-1.1.9-2 2-2s2 .9 2 2V18h2v-4h3v4h2V9.5c0-1.1.9-2 2-2s2 .9 2 2V18h2V9c0-2.21-1.79-4-4-4s-4 1.79-4 4v1h-2V9c0-2.21-1.79-4-4-4S6 6.79 6 9v9z"/>
                                        </svg>
                                    }
                                    value={sae.entrepreneurs_count}
                                    label="Entrepreneurs"
                                />
                                <StatCard 
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    }
                                    value={sae.programmes_count}
                                    label="Programmes"
                                />
                                <StatCard 
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 11H7v9h2v-9zm4 0h-2v9h2v-9zm4 0h-2v9h2v-9zm2-7H5v2h14V4zM6 19h12v2H6v-2z"/>
                                        </svg>
                                    }
                                    value={sae.projets.length}
                                    label="Projets"
                                />
                            </div>
                        </div>
                    </div>

                    {/* Informations détaillées */}
                    <div className="py-12">
                        <div className="max-w-7xl mx-auto px-6 lg:px-16">
                            <div className="text-center mb-12">
                                <h2 className="text-2xl font-poppins-bold text-gray-900 mb-3">À propos de {sae.nom_sae}</h2>
                                <div className="w-12 h-1 bg-lime-400 mx-auto"></div>
                            </div>
                            
                            <div className="grid lg:grid-cols-2 gap-6 mb-12">
                                <InfoCard 
                                    title="Description"
                                    content={sae.description}
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M13 3a9 9 0 0 0-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.954 8.954 0 0 0 13 21a9 9 0 0 0 0-18z"/>
                                        </svg>
                                    }
                                />
                                
                                <InfoCard 
                                    title="Vision"
                                    content={sae.vision}
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                        </svg>
                                    }
                                />
                                
                                <InfoCard 
                                    title="Mission"
                                    content={sae.mission}
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                        </svg>
                                    }
                                />
                                
                                <InfoCard 
                                    title="Objectifs"
                                    content={sae.objectifs}
                                    icon={
                                        <svg className="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                    }
                                />
                            </div>

                            {/* Services et Types */}
                            <div className="grid lg:grid-cols-2 gap-6 mb-12">
                                <div className="bg-white border border-gray-200 p-6">
                                    <div className="flex items-center mb-4">
                                        <div className="w-8 h-8 bg-lime-400/10 flex items-center justify-center mr-3">
                                            <svg className="w-4 h-4 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                            </svg>
                                        </div>
                                        <h3 className="text-lg font-poppins-bold text-gray-900">Services</h3>
                                    </div>
                                    <div 
                                        className="text-gray-700 leading-relaxed text-sm"
                                        dangerouslySetInnerHTML={{ __html: sae.services }}
                                    />
                                </div>

                                <div className="bg-white border border-gray-200 p-6">
                                    <div className="flex items-center mb-4">
                                        <div className="w-8 h-8 bg-lime-400/10 flex items-center justify-center mr-3">
                                            <svg className="w-4 h-4 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                                            </svg>
                                        </div>
                                        <h3 className="text-lg font-poppins-bold text-gray-900">Types de Services</h3>
                                    </div>
                                    <div className="flex flex-wrap gap-2">
                                        {sae.type_saes.map((type, index) => (
                                            <span 
                                                key={index}
                                                className="px-2 py-1 bg-lime-400/10 text-lime-600 font-poppins-medium text-xs border border-lime-400"
                                            >
                                                {type}
                                            </span>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {/* Section Contact/Action */}
                            <div className="bg-gray-50 border border-gray-200 p-8 text-center">
                                <h3 className="text-xl font-poppins-bold text-gray-900 mb-4">Intéressé par cette SAE ?</h3>
                                <p className="text-gray-600 mb-6 max-w-2xl mx-auto">
                                    Contactez directement cette structure d'accompagnement pour découvrir leurs services et programmes.
                                </p>
                                <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                    <a 
                                        href={`mailto:${sae.email_sae}`}
                                        className="inline-flex items-center justify-center px-6 py-3 bg-lime-400 text-black font-poppins-medium hover:bg-lime-600 transition-all duration-200"
                                    >
                                        <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                                        </svg>
                                        Contacter par email
                                    </a>
                                    <Link 
                                        href="/account-type-selection"
                                        className="inline-flex items-center justify-center px-6 py-3 bg-gray-100 text-gray-700 font-poppins-medium hover:bg-gray-200 transition-all duration-200"
                                    >
                                        <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                        </svg>
                                        Rejoindre la communauté
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Section Projets */}
                    <div className="py-12 bg-gray-50">
                        <div className="max-w-7xl mx-auto px-6 lg:px-16">
                            <div className="text-center mb-12">
                                <h2 className="text-2xl font-poppins-bold text-gray-900 mb-3">
                                    Projets Accompagnés
                                    <span className="text-lg font-poppins-normal text-gray-600 ml-3">
                                        ({sae.projets.length} projet{sae.projets.length > 1 ? 's' : ''})
                                    </span>
                                </h2>
                                <div className="w-12 h-1 bg-lime-400 mx-auto"></div>
                                <p className="text-gray-600 mt-3 max-w-2xl mx-auto">
                                    Découvrez les projets innovants accompagnés par notre structure
                                </p>
                            </div>
                            
                            {sae.projets.length > 0 ? (
                                <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                                    {sae.projets.map((projet) => (
                                        <ProjectCard key={projet.id} projet={projet} />
                                    ))}
                                </div>
                            ) : (
                                <div className="text-center py-16">
                                    <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mx-auto mb-6">
                                        <svg className="w-8 h-8 text-lime-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                                        </svg>
                                    </div>
                                    <h3 className="text-xl font-poppins-bold text-gray-900 mb-2">Aucun projet accompagné</h3>
                                    <p className="text-gray-600">Cette SAE n'a pas encore de projets accompagnés.</p>
                                </div>
                            )}
                        </div>
                    </div>

                    {/* Footer */}
                    <Footer />
                </>
            )}
        </div>
    );
}