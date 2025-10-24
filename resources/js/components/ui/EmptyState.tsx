import React from 'react';

interface EmptyStateProps {
    icon?: React.ReactNode;
    title: string;
    description: string;
    action?: {
        label: string;
        href?: string;
        onClick?: () => void;
    };
    className?: string;
}

export default function EmptyState({ 
    icon, 
    title, 
    description, 
    action, 
    className = "" 
}: EmptyStateProps) {
    const defaultIcon = (
        <svg className="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
        </svg>
    );

    const ActionButton = () => {
        if (!action) return null;

        const buttonContent = (
            <span className="text-sm font-medium">{action.label}</span>
        );

        if (action.href) {
            return (
                <a
                    href={action.href}
                    className="inline-flex items-center px-4 py-2 bg-lime-400 hover:bg-lime-500 text-white shadow-sm hover:shadow-lg transition-all duration-200"
                >
                    {buttonContent}
                    <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            );
        }

        if (action.onClick) {
            return (
                <button
                    onClick={action.onClick}
                    className="inline-flex items-center px-4 py-2 bg-lime-400 hover:bg-lime-500 text-white shadow-sm hover:shadow-lg transition-all duration-200"
                >
                    {buttonContent}
                    <svg className="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
            );
        }

        return null;
    };

    return (
        <div className={`text-center py-16 ${className}`}>
            <div className="w-16 h-16 bg-lime-400/10 flex items-center justify-center mx-auto mb-6">
                {icon || defaultIcon}
            </div>
            <h3 className="text-xl font-poppins-bold text-gray-900 mb-2">{title}</h3>
            <p className="text-gray-600 mb-6 max-w-md mx-auto">{description}</p>
            <ActionButton />
        </div>
    );
}
