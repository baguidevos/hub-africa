import { useState, useEffect } from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '@/components/AppBar';
import Footer from '@/components/Footer';
import {
    MapPin,
    Mail,
    Globe,
    Users,
    Briefcase,
    Target,
    Eye,
    Award,
    CheckCircle2,
    ArrowRight,
    Building2,
    GraduationCap,
    LayoutGrid
} from 'lucide-react';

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
    <div className="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4 group hover:border-brand-primary/30 transition-colors">
        <div className="w-12 h-12 bg-brand-primary/10 rounded-xl flex items-center justify-center text-brand-secondary group-hover:bg-brand-primary group-hover:text-white transition-colors">
            {icon}
        </div>
        <div>
            <div className="text-2xl font-bold text-gray-900">{value}</div>
            <div className="text-sm font-medium text-gray-500">{label}</div>
        </div>
    </div>
);

const InfoSection = ({ title, content, icon }: { title: string, content: string, icon: React.ReactNode }) => (
    <div className="bg-white rounded-2xl p-8 shadow-sm border border-gray-100 h-full hover:shadow-md transition-shadow">
        <div className="flex items-center gap-3 mb-6">
            <div className="p-2 bg-brand-primary/10 rounded-lg text-brand-secondary">
                {icon}
            </div>
            <h3 className="text-xl font-bold text-gray-900">{title}</h3>
        </div>
        <div
            className="text-gray-600 leading-relaxed prose prose-sm max-w-none"
            dangerouslySetInnerHTML={{ __html: content }}
        />
    </div>
);

const ProjectCard = ({ projet }: { projet: SaeDetailData['projets'][0] }) => (
    <Link
        href={`/projet/${projet.id}`}
        className="group bg-white rounded-2xl border border-gray-100 p-6 hover:shadow-lg hover:border-brand-primary/50 transition-all duration-300 block h-full"
    >
        <div className="flex items-start justify-between mb-4">
            <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-secondary/5 text-brand-secondary group-hover:bg-brand-secondary group-hover:text-white transition-colors">
                {projet.domaine}
            </span>
            <span className="text-xs font-medium text-gray-500 flex items-center gap-1.5">
                <div className="w-1.5 h-1.5 rounded-full bg-brand-primary"></div>
                {projet.etape}
            </span>
        </div>

        <h4 className="text-lg font-bold text-gray-900 mb-2 group-hover:text-brand-secondary transition-colors line-clamp-1">
            {projet.titre}
        </h4>

        <div
            className="text-gray-600 text-sm mb-6 line-clamp-2 leading-relaxed"
            dangerouslySetInnerHTML={{ __html: projet.description }}
        />

        <div className="flex items-center justify-between pt-4 border-t border-gray-50 mt-auto">
            <div className="flex items-center gap-2">
                <div className="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-xs font-bold text-gray-600">
                    {projet.entrepreneur.charAt(0)}
                </div>
                <span className="text-xs font-medium text-gray-600">{projet.entrepreneur}</span>
            </div>
            <div className="w-8 h-8 rounded-full bg-gray-50 flex items-center justify-center text-gray-400 group-hover:bg-brand-primary group-hover:text-brand-secondary transition-all">
                <ArrowRight className="w-4 h-4" />
            </div>
        </div>
    </Link>
);

export default function SaeDetailPage({ id }: SaeDetailPageProps) {
    const [sae, setSae] = useState<SaeDetailData | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        const fetchSaeDetail = async () => {
            try {
                const response = await fetch(`/api/saes/${id}`);
                if (!response.ok) throw new Error('Erreur lors du chargement des détails du SAE');
                const data = await response.json();
                setSae(data);
            } catch (err) {
                setError(err instanceof Error ? err.message : 'Une erreur est survenue');
            } finally {
                setLoading(false);
            }
        };

        if (id) fetchSaeDetail();
    }, [id]);

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50 font-dm-sans">
                <AppBar />
                <div className="max-w-7xl mx-auto px-6 lg:px-8 py-24">
                    <div className="animate-pulse space-y-8">
                        <div className="h-64 bg-gray-200 rounded-3xl w-full"></div>
                        <div className="grid lg:grid-cols-3 gap-8">
                            <div className="lg:col-span-2 space-y-8">
                                <div className="h-96 bg-gray-200 rounded-2xl"></div>
                            </div>
                            <div className="h-96 bg-gray-200 rounded-2xl"></div>
                        </div>
                    </div>
                </div>
            </div>
        );
    }

    if (error || !sae) {
        return (
            <div className="min-h-screen bg-gray-50 font-dm-sans">
                <AppBar />
                <div className="min-h-[60vh] flex items-center justify-center px-6">
                    <div className="max-w-md w-full bg-white rounded-2xl shadow-sm border border-gray-100 p-8 text-center">
                        <div className="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <Building2 className="w-8 h-8 text-red-400" />
                        </div>
                        <h2 className="text-2xl font-bold text-gray-900 mb-3">Structure non trouvée</h2>
                        <p className="text-gray-600 mb-8">{error || "La structure que vous recherchez n'existe pas."}</p>
                        <Link
                            href="/"
                            className="inline-flex items-center justify-center px-6 py-3 bg-brand-secondary text-white font-medium rounded-xl hover:bg-opacity-90 transition-all w-full"
                        >
                            Retour à l'accueil
                        </Link>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50 font-dm-sans selection:bg-brand-primary selection:text-brand-secondary">
            <Head title="Détail de la SAE" />
            <AppBar />

            <main className="pt-24 pb-16">
                <div className="max-w-7xl mx-auto px-6 lg:px-8">

                    {/* Hero Header */}
                    <div className="bg-white rounded-3xl p-8 lg:p-10 shadow-sm border border-gray-100 mb-8 relative overflow-hidden">
                        <div className="absolute top-0 right-0 w-64 h-64 bg-brand-primary/5 rounded-full -translate-y-1/2 translate-x-1/3 blur-3xl"></div>
                        <div className="absolute bottom-0 left-0 w-48 h-48 bg-brand-secondary/5 rounded-full translate-y-1/3 -translate-x-1/4 blur-2xl"></div>

                        <div className="relative flex flex-col lg:flex-row gap-8 items-start">
                            <div className="w-24 h-24 lg:w-32 lg:h-32 bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex-shrink-0">
                                <img
                                    src={sae.logo}
                                    alt={sae.nom_sae}
                                    className="w-full h-full object-contain"
                                />
                            </div>

                            <div className="flex-1">
                                <div className="flex flex-wrap items-center gap-3 mb-4">
                                    <span className="inline-flex items-center px-3 py-1 rounded-full bg-brand-primary text-brand-secondary text-xs font-bold uppercase tracking-wider shadow-sm">
                                        <Award className="w-3 h-3 mr-1.5" />
                                        SAE Certifiée
                                    </span>
                                    {sae.type_saes.map((type, index) => (
                                        <span key={index} className="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-medium border border-gray-200">
                                            {type}
                                        </span>
                                    ))}
                                </div>

                                <h1 className="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">
                                    {sae.nom_sae}
                                </h1>

                                <div className="flex flex-col sm:flex-row sm:items-center gap-4 text-gray-600 mb-6">
                                    <div className="flex items-center gap-2">
                                        <GraduationCap className="w-4 h-4 text-brand-secondary" />
                                        <span className="font-medium">{sae.nom_universite}</span>
                                    </div>
                                    <div className="hidden sm:block w-1 h-1 rounded-full bg-gray-300"></div>
                                    <div className="flex items-center gap-2">
                                        <Mail className="w-4 h-4 text-brand-primary" />
                                        <span>{sae.email_sae}</span>
                                    </div>
                                </div>

                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <StatCard
                                        icon={<Users className="w-5 h-5" />}
                                        value={sae.entrepreneurs_count}
                                        label="Entrepreneurs"
                                    />
                                    <StatCard
                                        icon={<LayoutGrid className="w-5 h-5" />}
                                        value={sae.programmes_count}
                                        label="Programmes"
                                    />
                                    <StatCard
                                        icon={<Briefcase className="w-5 h-5" />}
                                        value={sae.projets.length}
                                        label="Projets"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div className="grid lg:grid-cols-3 gap-8">
                        {/* Main Content */}
                        <div className="lg:col-span-2 space-y-8">
                            {/* Description */}
                            <section className="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                                <h2 className="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                                    <div className="p-2 bg-brand-secondary/10 rounded-lg text-brand-secondary">
                                        <Building2 className="w-5 h-5" />
                                    </div>
                                    À propos de la structure
                                </h2>
                                <div className="prose prose-lg text-gray-600 max-w-none leading-relaxed" dangerouslySetInnerHTML={{ __html: sae.description }} />
                            </section>

                            {/* Vision & Mission Grid */}
                            <div className="grid md:grid-cols-2 gap-6">
                                <InfoSection
                                    title="Notre Vision"
                                    content={sae.vision}
                                    icon={<Eye className="w-5 h-5" />}
                                />
                                <InfoSection
                                    title="Notre Mission"
                                    content={sae.mission}
                                    icon={<Target className="w-5 h-5" />}
                                />
                            </div>

                            {/* Objectifs */}
                            <section className="bg-white rounded-2xl p-8 shadow-sm border border-gray-100">
                                <h2 className="text-xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                                    <div className="p-2 bg-brand-primary/10 rounded-lg text-brand-secondary">
                                        <CheckCircle2 className="w-5 h-5" />
                                    </div>
                                    Nos Objectifs
                                </h2>
                                <div className="prose prose-lg text-gray-600 max-w-none leading-relaxed" dangerouslySetInnerHTML={{ __html: sae.objectifs }} />
                            </section>

                            {/* Projects Section */}
                            <section>
                                <div className="flex items-center justify-between mb-6">
                                    <h2 className="text-2xl font-bold text-gray-900">Projets Accompagnés</h2>
                                    <span className="px-3 py-1 bg-brand-secondary text-white rounded-full text-sm font-medium">
                                        {sae.projets.length} projets
                                    </span>
                                </div>

                                {sae.projets.length > 0 ? (
                                    <div className="grid md:grid-cols-2 gap-6">
                                        {sae.projets.map((projet) => (
                                            <ProjectCard key={projet.id} projet={projet} />
                                        ))}
                                    </div>
                                ) : (
                                    <div className="bg-white rounded-2xl p-12 text-center border border-gray-100 border-dashed">
                                        <div className="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                            <Briefcase className="w-8 h-8 text-gray-300" />
                                        </div>
                                        <h3 className="text-lg font-medium text-gray-900 mb-1">Aucun projet pour le moment</h3>
                                        <p className="text-gray-500">Cette structure n'a pas encore de projets visibles.</p>
                                    </div>
                                )}
                            </section>
                        </div>

                        {/* Sidebar */}
                        <div className="space-y-6">
                            {/* Contact Card */}
                            <div className="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 lg:sticky lg:top-24">
                                <h3 className="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6">Contact & Services</h3>

                                <div className="space-y-6">
                                    <div>
                                        <div className="text-sm font-medium text-gray-900 mb-2 flex items-center gap-2">
                                            <LayoutGrid className="w-4 h-4 text-brand-primary" />
                                            Services proposés
                                        </div>
                                        <div className="text-sm text-gray-600 bg-gray-50 p-4 rounded-xl leading-relaxed border-l-4 border-brand-primary" dangerouslySetInnerHTML={{ __html: sae.services }} />
                                    </div>

                                    <hr className="border-gray-100" />

                                    <div className="space-y-3">
                                        <a
                                            href={`mailto:${sae.email_sae}`}
                                            className="flex items-center justify-center w-full px-4 py-3 bg-brand-primary text-brand-secondary font-bold rounded-xl hover:bg-brand-primary/90 transition-all shadow-sm shadow-brand-primary/20"
                                        >
                                            <Mail className="w-4 h-4 mr-2" />
                                            Contacter par email
                                        </a>
                                        <Link
                                            href="/account-type-selection"
                                            className="flex items-center justify-center w-full px-4 py-3 bg-white border-2 border-brand-secondary text-brand-secondary font-bold rounded-xl hover:bg-brand-secondary hover:text-white transition-all"
                                        >
                                            Rejoindre la structure
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
            <Footer />
        </div>
    );
}
