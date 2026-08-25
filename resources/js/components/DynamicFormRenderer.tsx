import React, { useState } from 'react';
import { router, usePage } from '@inertiajs/react';
import { 
    CheckCircle2, 
    AlertCircle, 
    Upload, 
    FileText, 
    Calendar, 
    Clock, 
    Send, 
    Loader2,
    X
} from 'lucide-react';

interface FieldOption {
    label: string;
    value: string | number;
}

interface FieldValidation {
    min_length?: number;
    max_length?: number;
    min?: number;
    max?: number;
    min_date?: string;
    max_date?: string;
    min_choices?: number;
    max_choices?: number;
    max_size?: number;
    allowed_types?: string[];
}

interface FormFieldData {
    id: string;
    label: string;
    placeholder?: string;
    is_required?: boolean;
    options?: FieldOption[];
    validation?: FieldValidation;
    rows?: number;
    multiple?: boolean;
}

interface FormField {
    type: string;
    data: FormFieldData;
}

interface FormSection {
    type: string;
    data: {
        nom_section?: string;
        title?: string;
        fields_definition?: FormField[];
        fields?: FormField[];
        id?: string;
        label?: string;
    };
}

interface DynamicFormRendererProps {
    programmeId: number;
    form: {
        id: number;
        uuid: string;
        title: string;
        description?: string;
        corps_formulaire: any[];
        settings?: {
            confirmation_message?: string;
            progress_bar?: boolean;
        };
    };
    hasAlreadyApplied?: boolean;
}

export default function DynamicFormRenderer({
    programmeId,
    form,
    hasAlreadyApplied = false
}: DynamicFormRendererProps) {
    const { errors: serverErrors, flash } = usePage<{ errors: Record<string, string>; flash?: { success?: string } }>().props;

    // Normaliser les sections et champs
    const sections: { title: string; fields: FormField[] }[] = [];

    if (Array.isArray(form?.corps_formulaire)) {
        form.corps_formulaire.forEach((item, index) => {
            if (item.type === 'section' && (item.data?.fields_definition || item.data?.fields)) {
                sections.push({
                    title: item.data?.nom_section || item.data?.title || `Section ${index + 1}`,
                    fields: item.data?.fields_definition || item.data?.fields || []
                });
            } else if (item.data?.id) {
                // Si c'est directement un champ
                if (sections.length === 0) {
                    sections.push({ title: 'Informations Générales', fields: [] });
                }
                sections[0].fields.push(item);
            }
        });
    }

    // Calculer tous les champs à plat
    const allFields: FormField[] = [];
    sections.forEach(s => {
        s.fields.forEach(f => {
            if (f?.data?.id) allFields.push(f);
        });
    });

    const [formValues, setFormValues] = useState<Record<string, any>>(() => {
        const initial: Record<string, any> = {};
        allFields.forEach(f => {
            if (f.type === 'checkbox') {
                initial[f.data.id] = [];
            } else if (f.type === 'file') {
                initial[f.data.id] = null;
            } else {
                initial[f.data.id] = '';
            }
        });
        return initial;
    });

    const [clientErrors, setClientErrors] = useState<Record<string, string>>({});
    const [submitting, setSubmitting] = useState(false);
    const [submittedSuccess, setSubmittedSuccess] = useState(false);

    const handleTextChange = (fieldId: string, value: any) => {
        setFormValues(prev => ({ ...prev, [fieldId]: value }));
        if (clientErrors[fieldId]) {
            setClientErrors(prev => {
                const next = { ...prev };
                delete next[fieldId];
                return next;
            });
        }
    };

    const handleCheckboxChange = (fieldId: string, optionValue: string, checked: boolean) => {
        setFormValues(prev => {
            const currentList: string[] = Array.isArray(prev[fieldId]) ? prev[fieldId] : [];
            let updatedList: string[];
            if (checked) {
                updatedList = [...currentList, optionValue];
            } else {
                updatedList = currentList.filter(v => v !== optionValue);
            }
            return { ...prev, [fieldId]: updatedList };
        });

        if (clientErrors[fieldId]) {
            setClientErrors(prev => {
                const next = { ...prev };
                delete next[fieldId];
                return next;
            });
        }
    };

    const handleFileChange = (fieldId: string, file: File | null) => {
        setFormValues(prev => ({ ...prev, [fieldId]: file }));
        if (clientErrors[fieldId]) {
            setClientErrors(prev => {
                const next = { ...prev };
                delete next[fieldId];
                return next;
            });
        }
    };

    const validateForm = (): boolean => {
        const errors: Record<string, string> = {};

        allFields.forEach(field => {
            const id = field.data?.id;
            if (!id) return;

            const val = formValues[id];
            const isReq = field.data?.is_required;
            const label = field.data?.label || 'Ce champ';
            const validation = field.data?.validation || {};

            if (isReq) {
                if (field.type === 'checkbox') {
                    if (!Array.isArray(val) || val.length === 0) {
                        errors[id] = `Veuillez sélectionner au moins une option pour ${label}.`;
                    }
                } else if (field.type === 'file') {
                    if (!val) {
                        errors[id] = `Veuillez fournir un fichier pour ${label}.`;
                    }
                } else {
                    if (val === undefined || val === null || String(val).trim() === '') {
                        errors[id] = `Le champ "${label}" est obligatoire.`;
                    }
                }
            }

            if (val && field.type === 'email') {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(val)) {
                    errors[id] = `Veuillez saisir une adresse email valide.`;
                }
            }

            if (val && field.type === 'number') {
                if (validation.min !== undefined && validation.min !== null && validation.min !== '' && Number(val) < Number(validation.min)) {
                    errors[id] = `La valeur minimum autorisée est ${validation.min}.`;
                }
                if (validation.max !== undefined && validation.max !== null && validation.max !== '' && Number(val) > Number(validation.max)) {
                    errors[id] = `La valeur maximum autorisée est ${validation.max}.`;
                }
            }

            if (val && (field.type === 'text' || field.type === 'textarea')) {
                if (validation.min_length !== undefined && validation.min_length !== null && validation.min_length !== '' && Number(validation.min_length) > 0 && String(val).length < Number(validation.min_length)) {
                    errors[id] = `Le texte doit comporter au moins ${validation.min_length} caractères.`;
                }
                if (validation.max_length !== undefined && validation.max_length !== null && validation.max_length !== '' && Number(validation.max_length) > 0 && String(val).length > Number(validation.max_length)) {
                    errors[id] = `Le texte ne doit pas dépasser ${validation.max_length} caractères.`;
                }
            }
        });

        setClientErrors(errors);
        return Object.keys(errors).length === 0;
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        if (!validateForm()) {
            return;
        }

        setSubmitting(true);

        const formData = new FormData();
        allFields.forEach(field => {
            const id = field.data?.id;
            if (!id) return;

            const val = formValues[id];
            if (field.type === 'file' && val instanceof File) {
                formData.append(`responses[${id}]`, val);
            } else if (field.type === 'checkbox' && Array.isArray(val)) {
                val.forEach((item, idx) => {
                    formData.append(`responses[${id}][${idx}]`, item);
                });
            } else if (val !== null && val !== undefined) {
                formData.append(`responses[${id}]`, val);
            }
        });

        router.post(`/programme/${programmeId}/candidature`, formData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                setSubmitting(false);
                setSubmittedSuccess(true);
            },
            onError: (err) => {
                setSubmitting(false);
                console.error("Form errors:", err);
            }
        });
    };

    if (hasAlreadyApplied) {
        return (
            <div className="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center">
                <div className="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <CheckCircle2 className="w-8 h-8" />
                </div>
                <h3 className="text-xl font-bold text-gray-900 mb-2">Candidature déjà transmise</h3>
                <p className="text-gray-600 max-w-md mx-auto">
                    Vous avez déjà soumis une demande pour ce programme d'accompagnement. La structure d'accompagnement examine votre dossier.
                </p>
            </div>
        );
    }

    if (submittedSuccess || flash?.success) {
        return (
            <div className="bg-white border border-emerald-100 shadow-xl rounded-2xl p-8 sm:p-12 text-center">
                <div className="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <CheckCircle2 className="w-10 h-10" />
                </div>
                <h3 className="text-2xl font-bold text-gray-900 mb-3">Candidature envoyée avec succès !</h3>
                <p className="text-gray-600 max-w-lg mx-auto mb-8">
                    {form?.settings?.confirmation_message || "Merci pour votre soumission ! Votre candidature a été transmise avec succès à l'équipe du programme."}
                </p>
                <button
                    onClick={() => {
                        setSubmittedSuccess(false);
                    }}
                    className="inline-flex items-center px-6 py-3 rounded-xl bg-gray-900 text-white font-medium hover:bg-gray-800 transition"
                >
                    Soumettre une autre réponse
                </button>
            </div>
        );
    }

    if (allFields.length === 0) {
        return (
            <div className="bg-gray-50 border border-gray-200 rounded-2xl p-8 text-center">
                <p className="text-gray-500">Aucun champ de formulaire n'est configuré pour ce programme.</p>
            </div>
        );
    }

    // Rendu d'un champ selon son type
    const renderField = (field: FormField) => {
        const { type, data } = field;
        const id = data?.id;
        if (!id) return null;

        const val = formValues[id];
        const error = clientErrors[id] || serverErrors[`responses.${id}`];

        return (
            <div key={id} className="mb-6 last:mb-0">
                <label className="block text-sm font-semibold text-gray-800 mb-1.5">
                    {data.label}
                    {data.is_required && <span className="text-red-500 ml-1">*</span>}
                </label>

                {type === 'text' && (
                    <input
                        type="text"
                        value={val || ''}
                        placeholder={data.placeholder || ''}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'email' && (
                    <input
                        type="email"
                        value={val || ''}
                        placeholder={data.placeholder || 'exemple@email.com'}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'url' && (
                    <input
                        type="url"
                        value={val || ''}
                        placeholder={data.placeholder || 'https://...'}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'number' && (
                    <input
                        type="number"
                        value={val || ''}
                        placeholder={data.placeholder || ''}
                        min={data.validation?.min}
                        max={data.validation?.max}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'textarea' && (
                    <textarea
                        rows={data.rows || 4}
                        value={val || ''}
                        placeholder={data.placeholder || ''}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'select' && (
                    <div className="relative">
                        <select
                            value={val || ''}
                            onChange={(e) => handleTextChange(id, e.target.value)}
                            className={`w-full px-4 py-2.5 rounded-xl border appearance-none bg-white ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                        >
                            <option value="">Sélectionnez une option...</option>
                            {data.options?.map((opt, idx) => (
                                <option key={idx} value={opt.value}>{opt.label}</option>
                            ))}
                        </select>
                        <div className="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                )}

                {type === 'radio' && (
                    <div className="space-y-2 mt-2">
                        {data.options?.map((opt, idx) => (
                            <label key={idx} className="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer transition">
                                <input
                                    type="radio"
                                    name={id}
                                    value={opt.value}
                                    checked={String(val) === String(opt.value)}
                                    onChange={(e) => handleTextChange(id, e.target.value)}
                                    className="w-4 h-4 text-brand-primary border-gray-300 focus:ring-brand-primary"
                                />
                                <span className="text-sm font-medium text-gray-700">{opt.label}</span>
                            </label>
                        ))}
                    </div>
                )}

                {type === 'checkbox' && (
                    <div className="space-y-2 mt-2">
                        {data.options?.map((opt, idx) => {
                            const isChecked = Array.isArray(val) && val.includes(String(opt.value));
                            return (
                                <label key={idx} className="flex items-center gap-3 p-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer transition">
                                    <input
                                        type="checkbox"
                                        checked={isChecked}
                                        onChange={(e) => handleCheckboxChange(id, String(opt.value), e.target.checked)}
                                        className="w-4 h-4 rounded text-brand-primary border-gray-300 focus:ring-brand-primary"
                                    />
                                    <span className="text-sm font-medium text-gray-700">{opt.label}</span>
                                </label>
                            );
                        })}
                    </div>
                )}

                {type === 'date' && (
                    <div className="relative">
                        <input
                            type="date"
                            value={val || ''}
                            onChange={(e) => handleTextChange(id, e.target.value)}
                            className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                        />
                    </div>
                )}

                {type === 'time' && (
                    <input
                        type="time"
                        value={val || ''}
                        onChange={(e) => handleTextChange(id, e.target.value)}
                        className={`w-full px-4 py-2.5 rounded-xl border ${error ? 'border-red-500 ring-1 ring-red-500' : 'border-gray-300 focus:border-brand-primary focus:ring-2 focus:ring-brand-primary/20'} outline-none transition duration-150 text-gray-900 text-sm`}
                    />
                )}

                {type === 'file' && (
                    <div className="mt-1">
                        {val instanceof File ? (
                            <div className="flex items-center justify-between p-3.5 bg-gray-50 border border-gray-200 rounded-xl">
                                <div className="flex items-center gap-3 truncate">
                                    <FileText className="w-5 h-5 text-brand-primary flex-shrink-0" />
                                    <span className="text-sm font-medium text-gray-800 truncate">{val.name}</span>
                                    <span className="text-xs text-gray-500">({(val.size / 1024).toFixed(0)} Ko)</span>
                                </div>
                                <button
                                    type="button"
                                    onClick={() => handleFileChange(id, null)}
                                    className="text-gray-400 hover:text-red-500 p-1"
                                >
                                    <X className="w-4 h-4" />
                                </button>
                            </div>
                        ) : (
                            <label className={`flex flex-col items-center justify-center border-2 border-dashed rounded-xl p-6 cursor-pointer transition ${error ? 'border-red-400 bg-red-50/50' : 'border-gray-300 hover:border-brand-primary hover:bg-gray-50'}`}>
                                <Upload className="w-8 h-8 text-gray-400 mb-2" />
                                <span className="text-sm font-medium text-gray-700">Cliquez pour importer un fichier</span>
                                <span className="text-xs text-gray-500 mt-1">PDF, DOC, DOCX ou image</span>
                                <input
                                    type="file"
                                    onChange={(e) => {
                                        const file = e.target.files?.[0] || null;
                                        handleFileChange(id, file);
                                    }}
                                    className="hidden"
                                />
                            </label>
                        )}
                    </div>
                )}

                {error && (
                    <p className="flex items-center gap-1.5 text-xs text-red-600 mt-1.5 font-medium">
                        <AlertCircle className="w-3.5 h-3.5 flex-shrink-0" />
                        <span>{error}</span>
                    </p>
                )}
            </div>
        );
    };

    return (
        <form onSubmit={handleSubmit} className="space-y-8">
            {serverErrors.message && (
                <div className="p-4 bg-red-50 border border-red-200 rounded-xl flex items-center gap-3 text-red-700 text-sm font-medium">
                    <AlertCircle className="w-5 h-5 flex-shrink-0" />
                    <span>{serverErrors.message}</span>
                </div>
            )}

            {sections.map((section, sIdx) => (
                <div key={sIdx} className="bg-white rounded-2xl border border-gray-200/80 p-6 sm:p-8 shadow-sm">
                    {section.title && (
                        <div className="border-b border-gray-100 pb-4 mb-6">
                            <h4 className="text-lg font-bold text-gray-900">{section.title}</h4>
                        </div>
                    )}
                    <div>
                        {section.fields.map(field => renderField(field))}
                    </div>
                </div>
            ))}

            <div className="pt-4 flex justify-end">
                <button
                    type="submit"
                    disabled={submitting}
                    className="inline-flex items-center justify-center gap-2.5 px-8 py-3.5 bg-lime-400 text-black font-semibold rounded-xl hover:bg-lime-500 active:scale-98 transition duration-200 shadow-md shadow-lime-400/20 disabled:opacity-50"
                >
                    {submitting ? (
                        <>
                            <Loader2 className="w-5 h-5 animate-spin" />
                            <span>Envoi de votre candidature...</span>
                        </>
                    ) : (
                        <>
                            <Send className="w-5 h-5" />
                            <span>Soumettre ma candidature</span>
                        </>
                    )}
                </button>
            </div>
        </form>
    );
}
