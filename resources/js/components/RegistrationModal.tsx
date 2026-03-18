import React, { useState } from 'react';
import { X, CheckCircle } from 'lucide-react';

interface RegistrationModalProps {
    isOpen: boolean;
    onClose: () => void;
    eventId: number;
    onSuccess?: (participant: Participant) => void;
}

interface Participant {
    id: number;
    evenement_id: number;
    nom: string;
    prenom: string;
    email: string;
    created_at: string;
    updated_at: string;
}

interface FormErrors {
    nom?: string[];
    prenom?: string[];
    email?: string[];
    general?: string;
}

// Déclaration de la fonction Ziggy disponible globalement
declare function route(name: string, params?: Record<string, string | number>): string;

export default function RegistrationModal({
    isOpen,
    onClose,
    eventId,
    onSuccess,
}: RegistrationModalProps) {
    const [nom, setNom] = useState<string>('');
    const [prenom, setPrenom] = useState<string>('');
    const [email, setEmail] = useState<string>('');
    const [loading, setLoading] = useState<boolean>(false);
    const [errors, setErrors] = useState<FormErrors>({});
    const [success, setSuccess] = useState<boolean>(false);

    const reset = (): void => {
        setNom('');
        setPrenom('');
        setEmail('');
        setErrors({});
        setSuccess(false);
    };

    const handleClose = (): void => {
        reset();
        onClose();
    };

    const getXsrfToken = (): string => {
        return decodeURIComponent(
            document.cookie
                .split('; ')
                .find((row) => row.startsWith('XSRF-TOKEN='))
                ?.split('=')[1] ?? ''
        );
    };

    const handleSubmit = async (e: React.FormEvent<HTMLFormElement>): Promise<void> => {
        e.preventDefault();
        setErrors({});
        setLoading(true);

        try {
            const url = route('events.participants.store', { evenement: eventId });

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-XSRF-TOKEN': getXsrfToken(),
                },
                body: JSON.stringify({ nom, prenom, email }),
                credentials: 'include',
            });

            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors) {
                    setErrors(data.errors as FormErrors);
                } else {
                    setErrors({ general: (data.error as string) ?? 'Une erreur est survenue.' });
                }
                return;
            }

            setSuccess(true);
            onSuccess?.(data as Participant);

            setTimeout(() => {
                handleClose();
            }, 2000);
        } catch {
            setErrors({ general: 'Impossible de contacter le serveur.' });
        } finally {
            setLoading(false);
        }
    };

    if (!isOpen) return null;

    return (
        <div
            className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
            onClick={(e) => e.target === e.currentTarget && handleClose()}
        >
            <div className="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 p-7 relative">

                <button
                    onClick={handleClose}
                    className="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors"
                    aria-label="Fermer"
                >
                    <X size={20} />
                </button>

                {success ? (
                    <div className="flex flex-col items-center gap-3 py-6 text-center">
                        <CheckCircle size={48} className="text-green-500" />
                        <h2 className="text-xl font-semibold text-gray-800">Inscription confirmée !</h2>
                        <p className="text-gray-500 text-sm">
                            Vous êtes bien inscrit(e) à cet événement.
                        </p>
                    </div>
                ) : (
                    <>
                        <h2 className="text-xl font-semibold mb-1 text-gray-900">
                            Inscription à l'événement
                        </h2>
                        <p className="text-sm text-gray-500 mb-5">
                            Remplissez le formulaire pour confirmer votre place.
                        </p>

                        {errors.general && (
                            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-2 rounded-lg mb-4 text-sm">
                                {errors.general}
                            </div>
                        )}

                        <form onSubmit={handleSubmit} className="space-y-4">
                            {/* Nom */}
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Nom <span className="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    value={nom}
                                    onChange={(e: React.ChangeEvent<HTMLInputElement>) => setNom(e.target.value)}
                                    className={`block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm
                                        focus:outline-none focus:ring-2 focus:ring-brand-primary/50 transition
                                        ${errors.nom ? 'border-red-400 bg-red-50' : 'border-gray-300'}`}
                                    placeholder="Ex: Dupont"
                                />
                                {errors.nom && (
                                    <p className="text-red-500 text-xs mt-1">{errors.nom[0]}</p>
                                )}
                            </div>

                            {/* Prénom */}
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Prénom <span className="text-red-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    value={prenom}
                                    onChange={(e: React.ChangeEvent<HTMLInputElement>) => setPrenom(e.target.value)}
                                    className={`block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm
                                        focus:outline-none focus:ring-2 focus:ring-brand-primary/50 transition
                                        ${errors.prenom ? 'border-red-400 bg-red-50' : 'border-gray-300'}`}
                                    placeholder="Ex: Jean"
                                />
                                {errors.prenom && (
                                    <p className="text-red-500 text-xs mt-1">{errors.prenom[0]}</p>
                                )}
                            </div>

                            {/* Email */}
                            <div>
                                <label className="block text-sm font-medium text-gray-700 mb-1">
                                    Email <span className="text-red-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    value={email}
                                    onChange={(e: React.ChangeEvent<HTMLInputElement>) => setEmail(e.target.value)}
                                    className={`block w-full rounded-lg border px-3 py-2 text-sm text-gray-900 shadow-sm
                                        focus:outline-none focus:ring-2 focus:ring-brand-primary/50 transition
                                        ${errors.email ? 'border-red-400 bg-red-50' : 'border-gray-300'}`}
                                    placeholder="jean.dupont@email.com"
                                />
                                {errors.email && (
                                    <p className="text-red-500 text-xs mt-1">{errors.email[0]}</p>
                                )}
                            </div>

                            <button
                                type="submit"
                                disabled={loading}
                                className="w-full py-2.5 px-4 rounded-lg text-white font-semibold text-sm transition-all
                                    bg-brand-primary hover:bg-brand-primary/90 active:scale-[0.98]
                                    disabled:opacity-60 disabled:cursor-not-allowed"
                            >
                                {loading ? (
                                    <span className="flex items-center justify-center gap-2">
                                        <svg className="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
                                            <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4" />
                                            <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                                        </svg>
                                        Enregistrement...
                                    </span>
                                ) : (
                                    "Valider l'inscription"
                                )}
                            </button>
                        </form>
                    </>
                )}
            </div>
        </div>
    );
}