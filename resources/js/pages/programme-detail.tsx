import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AppBar from '../components/AppBar';
import Footer from '../components/Footer';
import DynamicFormRenderer from '../components/DynamicFormRenderer';
import { 
    Calendar, 
    Building2, 
    CheckCircle2, 
    Clock, 
    ArrowLeft, 
    ArrowRight,
    Info, 
    FileSpreadsheet,
    Mail,
    Phone
} from 'lucide-react';

interface Sae {
    id: number;
    nom_sae: string;
    logo?: string;
    description?: string;
    nom_universite?: string;
    email?: string;
    telephone?: string;
}

interface Form {
    id: number;
    uuid: string;
    title: string;
    description?: string;
    corps_formulaire: any[];
    settings?: any;
    is_active: boolean;
}

interface Programme {
    id: number;
    nom_du_programme: string;
    description_du_programme?: string;
    debut_inscription?: string;
    fin_inscription?: string;
    date_debut?: string;
    date_fin?: string;
    etat_de_fermeture: boolean;
    is_open: boolean;
    sae?: Sae;
    form?: Form;
    has_already_applied?: boolean;
}

export default function ProgrammeDetail({ programme }: { programme: Programme }) {
    if (!programme) {
        return (
            <div className="min-h-screen bg-gray-50 flex flex-col justify-between">
                <AppBar showBackButton={false} />
                <div className="pt-32 pb-16 px-6 text-center">
                    <h1 className="text-2xl font-bold text-gray-900 mb-4">Programme introuvable</h1>
                    <p className="text-gray-600 mb-8">Le programme que vous recherchez n'existe pas ou a été désactivé.</p>
                    <Link
                        href="/programmes"
                        className="inline-flex items-center px-6 py-3 bg-lime-400 text-black font-semibold rounded-xl hover:bg-lime-500 transition"
                    >
                        Voir tous les programmes
                    </Link>
                </div>
                <Footer mail={null} />
            </div>
        );
    }

    return (
        <div className="min-h-screen bg-gray-50 flex flex-col justify-between font-sans">
            <Head title={`${programme.nom_du_programme} - Programmes d'Accompagnement`} />
            
            <AppBar showBackButton={false} />

            <main className="pt-28 pb-20 px-6 lg:px-12 flex-grow">
                <div className="max-w-5xl mx-auto space-y-10">
                    
                    {/* Header Banner */}
                    <div className="bg-white rounded-3xl p-8 lg:p-10 border border-gray-200/80 shadow-sm relative overflow-hidden">
                        <div className="absolute top-0 right-0 w-80 h-80 bg-lime-400/10 rounded-full blur-3xl -mr-20 -mt-20 pointer-events-none"></div>

                        <div className="flex flex-wrap items-center justify-between gap-4 mb-6">
                            <div className="flex items-center gap-2">
                                <span className={`inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold rounded-full ${
                                    programme.is_open 
                                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' 
                                        : 'bg-red-50 text-red-700 border border-red-200'
                                }`}>
                                    <span className={`w-2 h-2 rounded-full ${programme.is_open ? 'bg-emerald-500 animate-pulse' : 'bg-red-500'}`}></span>
                                    {programme.is_open ? 'Inscriptions ouvertes' : 'Inscriptions clôturées'}
                                </span>

                                {programme.sae?.nom_universite && (
                                    <span className="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                        {programme.sae.nom_universite}
                                    </span>
                                )}
                            </div>

                            {programme.sae && (
                                <Link 
                                    href={`/sae/${programme.sae.id}`} 
                                    className="flex items-center gap-3 text-gray-700 hover:text-brand-primary transition group"
                                >
                                    {programme.sae.logo ? (
                                        <img src={programme.sae.logo} alt={programme.sae.nom_sae} className="w-9 h-9 object-contain rounded-lg border border-gray-100" />
                                    ) : (
                                        <div className="w-9 h-9 bg-gray-100 rounded-lg flex items-center justify-center text-gray-600 font-bold text-xs">
                                            {programme.sae.nom_sae.substring(0, 2).toUpperCase()}
                                        </div>
                                    )}
                                    <span className="font-semibold text-sm group-hover:underline">{programme.sae.nom_sae}</span>
                                </Link>
                            )}
                        </div>

                        <h1 className="text-3xl lg:text-4xl font-extrabold text-gray-900 mb-6 leading-tight">
                            {programme.nom_du_programme}
                        </h1>

                        {/* Badges temporels */}
                        <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-100">
                            <div className="flex items-center gap-3 p-3 bg-gray-50/80 rounded-2xl">
                                <Calendar className="w-5 h-5 text-lime-600 flex-shrink-0" />
                                <div>
                                    <div className="text-xs text-gray-500 font-medium">Début inscriptions</div>
                                    <div className="text-sm font-bold text-gray-900">{programme.debut_inscription || 'Non défini'}</div>
                                </div>
                            </div>

                            <div className="flex items-center gap-3 p-3 bg-gray-50/80 rounded-2xl">
                                <Clock className="w-5 h-5 text-amber-600 flex-shrink-0" />
                                <div>
                                    <div className="text-xs text-gray-500 font-medium">Fin inscriptions</div>
                                    <div className="text-sm font-bold text-gray-900">{programme.fin_inscription || 'Non défini'}</div>
                                </div>
                            </div>

                            <div className="flex items-center gap-3 p-3 bg-gray-50/80 rounded-2xl">
                                <Calendar className="w-5 h-5 text-indigo-600 flex-shrink-0" />
                                <div>
                                    <div className="text-xs text-gray-500 font-medium">Lancement programme</div>
                                    <div className="text-sm font-bold text-gray-900">{programme.date_debut || 'À venir'}</div>
                                </div>
                            </div>

                            <div className="flex items-center gap-3 p-3 bg-gray-50/80 rounded-2xl">
                                <Building2 className="w-5 h-5 text-emerald-600 flex-shrink-0" />
                                <div>
                                    <div className="text-xs text-gray-500 font-medium">Fin programme</div>
                                    <div className="text-sm font-bold text-gray-900">{programme.date_fin || 'À venir'}</div>
                                </div>
                            </div>
                        </div>

                        {/* CTA Postuler */}
                        {programme.is_open ? (
                            <div className="pt-6 mt-4 border-t border-gray-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div>
                                    <h3 className="text-base font-bold text-gray-900">Ce programme vous intéresse ?</h3>
                                    <p className="text-sm text-gray-500">Connectez-vous à votre espace entrepreneur pour soumettre votre dossier.</p>
                                </div>
                                <a
                                    href="/entrepreneur/login"
                                    className="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-lime-400 text-black font-bold text-sm hover:bg-lime-500 shadow-md shadow-lime-400/20 transition hover:scale-105"
                                >
                                    <span>Postuler au programme</span>
                                    <ArrowRight className="w-4 h-4" />
                                </a>
                            </div>
                        ) : (
                            <div className="pt-6 mt-4 border-t border-gray-100 flex items-center justify-between">
                                <span className="text-sm font-semibold text-gray-500">Les inscriptions pour ce programme sont actuellement clôturées.</span>
                            </div>
                        )}
                    </div>

                    {/* Présentation du programme */}
                    {programme.description_du_programme && (
                        <div className="bg-white rounded-3xl p-8 lg:p-10 border border-gray-200/80 shadow-sm space-y-4">
                            <h2 className="text-xl font-bold text-gray-900 flex items-center gap-2.5">
                                <Info className="w-5 h-5 text-brand-primary" />
                                À propos de ce programme
                            </h2>
                            <div className="text-gray-700 leading-relaxed text-base whitespace-pre-line">
                                {programme.description_du_programme}
                            </div>
                        </div>
                    )}

                    {/* Structure organisatrice */}
                    {programme.sae && (
                        <div className="bg-white rounded-3xl p-8 lg:p-10 border border-gray-200/80 shadow-sm space-y-4">
                            <h2 className="text-xl font-bold text-gray-900 flex items-center gap-2.5">
                                <Building2 className="w-5 h-5 text-brand-primary" />
                                Structure d'Accompagnement (SAE)
                            </h2>
                            <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pt-2">
                                <div className="space-y-2">
                                    <h3 className="text-lg font-bold text-gray-900">{programme.sae.nom_sae}</h3>
                                    {programme.sae.description && (
                                        <p className="text-sm text-gray-600 max-w-2xl">{programme.sae.description}</p>
                                    )}
                                    <div className="flex flex-wrap gap-4 text-xs text-gray-500 pt-2">
                                        {programme.sae.email && (
                                            <span className="flex items-center gap-1.5">
                                                <Mail className="w-4 h-4 text-gray-400" /> {programme.sae.email}
                                            </span>
                                        )}
                                        {programme.sae.telephone && (
                                            <span className="flex items-center gap-1.5">
                                                <Phone className="w-4 h-4 text-gray-400" /> {programme.sae.telephone}
                                            </span>
                                        )}
                                    </div>
                                </div>
                                <Link
                                    href={`/sae/${programme.sae.id}`}
                                    className="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-semibold transition"
                                >
                                    Consulter la SAE
                                </Link>
                            </div>
                        </div>
                    )}

                    {/* Zone de Candidature / Formulaire (masquée temporairement) */}
                    {/* 
                    <div id="candidature" className="space-y-6">
                        <div className="flex items-center justify-between">
                            <div>
                                <h2 className="text-2xl font-extrabold text-gray-900 flex items-center gap-3">
                                    <FileSpreadsheet className="w-6 h-6 text-brand-primary" />
                                    Postuler au programme
                                </h2>
                                <p className="text-sm text-gray-500 mt-1">
                                    Veuillez remplir le formulaire ci-dessous pour soumettre votre candidature.
                                </p>
                            </div>
                        </div>

                        {programme.is_open ? (
                            programme.form ? (
                                <DynamicFormRenderer
                                    programmeId={programme.id}
                                    form={programme.form}
                                    hasAlreadyApplied={programme.has_already_applied}
                                />
                            ) : (
                                <div className="bg-white rounded-3xl p-10 border border-gray-200/80 text-center shadow-sm">
                                    <Info className="w-12 h-12 text-gray-400 mx-auto mb-3" />
                                    <h3 className="text-lg font-bold text-gray-800 mb-1">Aucun formulaire requis</h3>
                                    <p className="text-sm text-gray-500 max-w-md mx-auto">
                                        Les inscriptions pour ce programme se font directement auprès de la structure d'accompagnement organisatrice.
                                    </p>
                                </div>
                            )
                        ) : (
                            <div className="bg-red-50 border border-red-200 rounded-3xl p-10 text-center">
                                <div className="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <Clock className="w-7 h-7" />
                                </div>
                                <h3 className="text-xl font-bold text-red-900 mb-2">Inscriptions clôturées</h3>
                                <p className="text-sm text-red-700 max-w-md mx-auto">
                                    La période d'inscription pour ce programme est terminée ou a été fermée par les organisateurs.
                                </p>
                            </div>
                        )}
                    </div>
                    */}

                </div>
            </main>

            <Footer mail={null} />
        </div>
    );
}
