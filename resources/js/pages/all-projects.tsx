import React, { useState } from 'react';
import { Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import SimpleAnimate from '../components/SimpleAnimate';
import EmptyState from '../components/ui/EmptyState';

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

    // SVG component for user avatar
    const UserAvatar = () => (
        <svg 
            className="w-full h-full text-gray-400" 
            fill="currentColor" 
            viewBox="0 0 24 24"
        >
            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
        </svg>
    );

    return (
        <div className="min-h-screen bg-white font-jakarta-sans">
            {/* AppBar */}
            <AppBar showBackButton={false} />
            
            {/* Main Content */}
            <main className="py-24 px-6 lg:px-16 relative bg-gray-50">
                {/* Decorative elements */}
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute top-0 left-0 w-64 h-64 bg-lime-400/10 rounded-full opacity-30 -translate-y-1/2 -translate-x-1/2 blur-3xl"></div>
                    <div className="absolute bottom-0 right-0 w-64 h-64 bg-gray-100 rounded-full opacity-30 translate-y-1/2 translate-x-1/2 blur-3xl"></div>
                </div>
                
                <div className="max-w-7xl mx-auto relative z-10">
                    {/* Section header */}
                    <div className="text-center mb-16">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-medium mb-4">
                            Projets inspirants
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-jakarta-bold text-gray-900 mb-6 animate-fade-in-up delay-200">
                            Tous nos <span className="text-lime-600">projets innovants</span>
                        </h1>
                        <p className="text-xl text-gray-600 max-w-3xl mx-auto">
                            Explorez l'ensemble des initiatives entrepreneuriales développées par notre communauté d'étudiants et d'entrepreneurs.
                        </p>
                    </div>

                    {/* Filter tabs */}
                    <div className="flex flex-wrap justify-center gap-2 mb-16">
                        {domains.map((domain) => (
                            <button 
                                key={domain}
                                onClick={() => setActiveFilter(domain)}
                                className={`px-6 py-2.5 text-sm font-medium border-2 transition-all ${
                                    activeFilter === domain
                                        ? 'bg-lime-400 text-white border-lime-400'
                                        : 'bg-white text-gray-600 border-gray-300 hover:shadow-lg hover:text-white hover:bg-lime-400'
                                }`}
                            >
                                {domain}
                            </button>
                        ))}
                    </div>

                    {/* Projects grid */}
                    {filteredProjets.length > 0 ? (
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                            {filteredProjets.map((projet, index) => (
                            <SimpleAnimate key={projet.id}>
                                <div className="group bg-white shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300 hover:-translate-y-1">
                                    {/* Image avec overlay minimal */}
                                    <div className="relative h-48 overflow-hidden">
                                        <img 
                                            src={projet.image} 
                                            alt={projet.title} 
                                            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                                        />
                                        <div className="absolute inset-0 bg-gray-100"></div>
                                        
                                        {/* Tag minimaliste */}
                                        <div className="absolute top-4 left-4">
                                            <span className="inline-flex items-center px-3 py-1 text-xs font-medium bg-lime-400/20 text-lime-600 backdrop-blur-sm">
                                                <div className="w-1.5 h-1.5 bg-current mr-2"></div>
                                                {projet.tag}
                                            </span>
                                        </div>
                                        
                                        {/* Progress minimal */}
                                        <div className="absolute bottom-4 left-4 right-4">
                                            <div className="flex items-center justify-between text-white text-xs font-medium mb-1">
                                                <span>Progression</span>
                                                <span>{projet.progress}%</span>
                                            </div>
                                            <div className="w-full bg-white/20 h-1">
                                                <div 
                                                    className="h-1 bg-white transition-all duration-500"
                                                    style={{ width: `${projet.progress}%` }}
                                                ></div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {/* Contenu principal */}
                                    <div className="p-6">
                                        {/* Titre */}
                                        <h3 className="text-lg font-jakarta-bold text-gray-900 mb-2 group-hover:text-white transition-colors line-clamp-2">
                                            {projet.title}
                                        </h3>
                                        
                                        {/* Description */}
                                        <div 
                                            className="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed"
                                            dangerouslySetInnerHTML={{ __html: projet.description }}
                                        />
                                        
                                        {/* Informations créateur */}
                                        <div className="flex items-center justify-between mb-4">
                                            <div className="flex items-center">
                                                <div className="w-8 h-8 bg-gray-100 flex items-center justify-center mr-3">
                                                    <UserAvatar />
                                                </div>
                                                <div>
                                                    <p className="text-xs font-medium text-gray-900">{projet.creator.name}</p>
                                                    <p className="text-xs text-gray-500">{projet.creator.role}</p>
                                                </div>
                                            </div>
                                            
                                            {/* Statut */}
                                            <div className="flex items-center text-xs text-gray-500">
                                                <div className="w-2 h-2 bg-lime-600 mr-2"></div>
                                                <span>{projet.tag}</span>
                                            </div>
                                        </div>
                                        
                                        {/* SAE info si disponible */}
                                        {projet.sae && (
                                            <div className="mb-4 p-3 bg-gray-50 border border-gray-200">
                                                <div className="flex items-center text-xs text-gray-600">
                                                    <svg className="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fillRule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clipRule="evenodd" />
                                                    </svg>
                                                    <span>{projet.sae.nom} - {projet.sae.universite}</span>
                                                </div>
                                            </div>
                                        )}
                                        
                                        {/* Bouton d'action minimaliste */}
                                        <a 
                                            href={`/projet/${projet.id}`}
                                            className="w-full group/btn flex items-center justify-center px-4 py-2.5 bg-gray-50 hover:bg-lime-400 shadow-sm hover:shadow-lg transition-all duration-200"
                                        >
                                            <span className="text-sm font-medium text-gray-700 group-hover/btn:text-white">Voir le projet</span>
                                            <svg className="w-4 h-4 ml-2 text-gray-400 group-hover/btn:text-white group-hover/btn:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </SimpleAnimate>
                            ))}
                        </div>
                    ) : (
                        <EmptyState
                            icon={
                                <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                            }
                            title="Aucun projet pour le moment"
                            description={`Il n'y a pas encore de projets ${activeFilter !== 'Tous' ? `dans le domaine "${activeFilter}"` : 'développés par notre communauté'}. Revenez bientôt pour découvrir les initiatives entrepreneuriales innovantes.`}
                        />
                    )}

                    {/* Results count */}
                    <div className="mt-16 text-center">
                        <p className="text-gray-600">
                            {filteredProjets.length} projet{filteredProjets.length > 1 ? 's' : ''} 
                            {activeFilter !== 'Tous' && ` dans la catégorie "${activeFilter}"`}
                        </p>
                    </div>
                </div>
            </main>
            
            {/* Footer */}
            <Footer />
        </div>
    );
}