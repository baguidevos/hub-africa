import React, { useState, useEffect, useRef } from 'react';
import { Head } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';

// Types pour les données de performance
interface PerformanceData {
    projets: {
        total: number;
        parSecteur: { [key: string]: number };
        evolution: { mois: string; count: number }[];
    };
    entrepreneurs: {
        total: number;
        evolution: { mois: string; count: number }[];
        parStatut: { [key: string]: number };
    };
    saes: {
        total: number;
        parUniversite: { [key: string]: number };
    };
    evenements: {
        total: number;
        parCategorie: { [key: string]: number };
        evolution: { mois: string; count: number }[];
    };
    articles: {
        total: number;
        evolution: { mois: string; count: number }[];
    };
}

// Composant de graphique générique
const ChartComponent = ({ 
    type, 
    data, 
    options, 
    title, 
    className = "" 
}: { 
    type: 'line' | 'bar' | 'doughnut' | 'pie';
    data: any;
    options?: any;
    title: string;
    className?: string;
}) => {
    const canvasRef = useRef<HTMLCanvasElement>(null);
    const chartRef = useRef<any>(null);

    useEffect(() => {
        if (!canvasRef.current) return;

        // Import dynamique de Chart.js
        import('chart.js').then((Chart) => {
            if (chartRef.current) {
                chartRef.current.destroy();
            }

            chartRef.current = new Chart.Chart(canvasRef.current, {
                type,
                data,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom' as const,
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: 'white',
                            bodyColor: 'white',
                            borderColor: '#10B981',
                            borderWidth: 1,
                        }
                    },
                    ...options
                }
            });
        });

        return () => {
            if (chartRef.current) {
                chartRef.current.destroy();
            }
        };
    }, [type, data, options]);

    return (
        <div className={`bg-white rounded-xl shadow-sm border border-gray-200 p-6 ${className}`}>
            <h3 className="text-lg font-poppins-bold text-gray-900 mb-4">{title}</h3>
            <div className="relative h-80">
                <canvas ref={canvasRef}></canvas>
            </div>
        </div>
    );
};

// Composant de carte de statistique
const StatCard = ({ 
    title, 
    value, 
    icon, 
    trend, 
    color = "lime" 
}: { 
    title: string; 
    value: number | string; 
    icon: React.ReactNode; 
    trend?: { value: number; label: string };
    color?: string;
}) => {
    const colorClasses = {
        lime: 'bg-lime-400',
        blue: 'bg-blue-400',
        purple: 'bg-purple-400',
        orange: 'bg-orange-400',
        red: 'bg-red-400',
        green: 'bg-green-400'
    };

    return (
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
            <div className="flex items-center justify-between mb-4">
                <div className={`w-12 h-12 ${colorClasses[color as keyof typeof colorClasses]} rounded-lg flex items-center justify-center text-white`}>
                    {icon}
                </div>
                {trend && (
                    <div className={`text-sm font-poppins font-medium ${trend.value >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                        {trend.value >= 0 ? '+' : ''}{trend.value}% {trend.label}
                    </div>
                )}
            </div>
            <div>
                <h3 className="text-2xl font-poppins-bold text-gray-900 mb-1">{value}</h3>
                <p className="text-sm font-poppins text-gray-600">{title}</p>
            </div>
        </div>
    );
};

export default function Performances() {
    const [data, setData] = useState<PerformanceData | null>(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

    useEffect(() => {
        const fetchPerformanceData = async () => {
            try {
                const response = await fetch('http://localhost:8000/api/performances');
                if (!response.ok) {
                    throw new Error('Erreur lors du chargement des données');
                }
                const apiData = await response.json();
                setData(apiData);
            } catch (err) {
                console.error('Erreur API:', err);
                // En cas d'erreur API, utiliser des données de démonstration
                const mockData: PerformanceData = {
                    projets: {
                        total: 0,
                        parSecteur: {},
                        evolution: []
                    },
                    entrepreneurs: {
                        total: 0,
                        evolution: [],
                        parStatut: {}
                    },
                    saes: {
                        total: 0,
                        parUniversite: {}
                    },
                    evenements: {
                        total: 0,
                        parCategorie: {},
                        evolution: []
                    },
                    articles: {
                        total: 0,
                        evolution: []
                    }
                };
                setData(mockData);
                setError('Données de démonstration - API non disponible');
            } finally {
                setLoading(false);
            }
        };

        fetchPerformanceData();
    }, []);

    if (loading) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-7xl mx-auto">
                        <div className="text-center mb-16">
                            <div className="h-8 bg-gray-300 rounded mb-4 mx-auto w-96 animate-pulse"></div>
                            <div className="h-4 bg-gray-300 rounded mb-12 mx-auto w-64 animate-pulse"></div>
                        </div>
                        <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            {[...Array(4)].map((_, i) => (
                                <div key={i} className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                    <div className="h-12 w-12 bg-gray-300 rounded-lg mb-4 animate-pulse"></div>
                                    <div className="h-8 bg-gray-300 rounded mb-2 animate-pulse"></div>
                                    <div className="h-4 bg-gray-300 rounded animate-pulse"></div>
                                </div>
                            ))}
                        </div>
                        <div className="grid md:grid-cols-2 gap-6">
                            {[...Array(4)].map((_, i) => (
                                <div key={i} className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                                    <div className="h-6 bg-gray-300 rounded mb-4 animate-pulse"></div>
                                    <div className="h-80 bg-gray-300 rounded animate-pulse"></div>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    if (error || !data) {
        return (
            <div className="min-h-screen bg-gray-50">
                <AppBar showBackButton={false} />
                <div className="pt-24 pb-16 px-6 lg:px-16">
                    <div className="max-w-7xl mx-auto text-center">
                        <div className="text-red-600 mb-4">
                            <svg className="w-16 h-16 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fillRule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clipRule="evenodd" />
                            </svg>
                            <p className="text-lg font-poppins font-medium">{error}</p>
                        </div>
                    </div>
                </div>
                <Footer />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50">
            <Head title="Performances de la Plateforme - Koworkers" />
            <AppBar showBackButton={false} />
            
            <div className="pt-24 pb-16 px-6 lg:px-16">
                <div className="max-w-7xl mx-auto">
                    {/* Header */}
                    <div className="text-center mb-16">
                        <span className="inline-block px-3 py-1 bg-lime-400/10 text-lime-600 text-sm font-poppins-bold mb-4">
                            Tableau de bord
                        </span>
                        <h1 className="text-4xl lg:text-5xl font-poppins-bold text-gray-900 mb-6">
                            Performances de la <span className="text-lime-600">Plateforme</span>
                        </h1>
                        <p className="text-xl font-poppins text-gray-600 max-w-3xl mx-auto">
                            Suivez l'évolution et les performances de votre écosystème entrepreneurial en temps réel.
                        </p>
                    </div>

                    {/* Statistiques principales */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                        <StatCard
                            title="Projets Totaux"
                            value={data.projets.total}
                            icon={
                                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            }
                            trend={{ value: 12, label: 'ce mois' }}
                            color="lime"
                        />
                        <StatCard
                            title="Entrepreneurs Actifs"
                            value={data.entrepreneurs.total}
                            icon={
                                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                                </svg>
                            }
                            trend={{ value: 8, label: 'ce mois' }}
                            color="blue"
                        />
                        <StatCard
                            title="SAEs Partenaires"
                            value={data.saes.total}
                            icon={
                                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clipRule="evenodd" />
                                </svg>
                            }
                            trend={{ value: 2, label: 'ce mois' }}
                            color="purple"
                        />
                        <StatCard
                            title="Événements Organisés"
                            value={data.evenements.total}
                            icon={
                                <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                    <path fillRule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clipRule="evenodd" />
                                </svg>
                            }
                            trend={{ value: 15, label: 'ce mois' }}
                            color="orange"
                        />
                    </div>

                    {/* Graphiques principaux */}
                    <div className="grid md:grid-cols-2 gap-6 mb-8">
                        <ChartComponent
                            type="line"
                            title="Évolution des Projets"
                            data={{
                                labels: data.projets.evolution.map(item => item.mois),
                                datasets: [{
                                    label: 'Nouveaux Projets',
                                    data: data.projets.evolution.map(item => item.count),
                                    borderColor: '#10B981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    fill: true,
                                    tension: 0.4
                                }]
                            }}
                            options={{
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    }
                                }
                            }}
                        />
                        <ChartComponent
                            type="line"
                            title="Évolution des Entrepreneurs"
                            data={{
                                labels: data.entrepreneurs.evolution.map(item => item.mois),
                                datasets: [{
                                    label: 'Nouveaux Entrepreneurs',
                                    data: data.entrepreneurs.evolution.map(item => item.count),
                                    borderColor: '#3B82F6',
                                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                    fill: true,
                                    tension: 0.4
                                }]
                            }}
                            options={{
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    }
                                }
                            }}
                        />
                    </div>

                    {/* Graphiques de répartition */}
                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <ChartComponent
                            type="doughnut"
                            title="Projets par Secteur"
                            data={{
                                labels: Object.keys(data.projets.parSecteur),
                                datasets: [{
                                    data: Object.values(data.projets.parSecteur),
                                    backgroundColor: [
                                        '#10B981', '#3B82F6', '#8B5CF6', 
                                        '#F59E0B', '#EF4444', '#06B6D4'
                                    ],
                                    borderColor: '#ffffff',
                                    borderWidth: 2
                                }]
                            }}
                        />
                        <ChartComponent
                            type="doughnut"
                            title="Statut des Entrepreneurs"
                            data={{
                                labels: Object.keys(data.entrepreneurs.parStatut),
                                datasets: [{
                                    data: Object.values(data.entrepreneurs.parStatut),
                                    backgroundColor: [
                                        '#10B981', '#F59E0B', '#6B7280'
                                    ],
                                    borderColor: '#ffffff',
                                    borderWidth: 2
                                }]
                            }}
                        />
                        <ChartComponent
                            type="doughnut"
                            title="SAEs par Université"
                            data={{
                                labels: Object.keys(data.saes.parUniversite),
                                datasets: [{
                                    data: Object.values(data.saes.parUniversite),
                                    backgroundColor: [
                                        '#8B5CF6', '#3B82F6', '#10B981', '#F59E0B'
                                    ],
                                    borderColor: '#ffffff',
                                    borderWidth: 2
                                }]
                            }}
                        />
                    </div>

                    {/* Graphiques d'événements et articles */}
                    <div className="grid md:grid-cols-2 gap-6">
                        <ChartComponent
                            type="bar"
                            title="Événements par Mois"
                            data={{
                                labels: data.evenements.evolution.map(item => item.mois),
                                datasets: [{
                                    label: 'Événements',
                                    data: data.evenements.evolution.map(item => item.count),
                                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                                    borderColor: '#F59E0B',
                                    borderWidth: 1
                                }]
                            }}
                            options={{
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    }
                                }
                            }}
                        />
                        <ChartComponent
                            type="bar"
                            title="Articles Publiés par Mois"
                            data={{
                                labels: data.articles.evolution.map(item => item.mois),
                                datasets: [{
                                    label: 'Articles',
                                    data: data.articles.evolution.map(item => item.count),
                                    backgroundColor: 'rgba(139, 92, 246, 0.8)',
                                    borderColor: '#8B5CF6',
                                    borderWidth: 1
                                }]
                            }}
                            options={{
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    },
                                    x: {
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.1)'
                                        }
                                    }
                                }
                            }}
                        />
                    </div>

                    {/* Informations supplémentaires */}
                    <div className="mt-12 bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                        <h3 className="text-xl font-poppins-bold text-gray-900 mb-6">Métriques Clés</h3>
                        <div className="grid md:grid-cols-3 gap-6">
                            <div className="text-center">
                                <div className="text-3xl font-poppins-bold text-lime-600 mb-2">85%</div>
                                <div className="text-sm font-poppins text-gray-600">Taux de Réussite des Projets</div>
                            </div>
                            <div className="text-center">
                                <div className="text-3xl font-poppins-bold text-blue-600 mb-2">92%</div>
                                <div className="text-sm font-poppins text-gray-600">Satisfaction des Entrepreneurs</div>
                            </div>
                            <div className="text-center">
                                <div className="text-3xl font-poppins-bold text-purple-600 mb-2">78%</div>
                                <div className="text-sm font-poppins text-gray-600">Taux de Participation aux Événements</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <Footer />
        </div>
    );
}
