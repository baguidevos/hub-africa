import '../css/app.css';

import React, { useState, useEffect } from 'react';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createRoot } from 'react-dom/client';
import { initializeTheme } from './hooks/use-appearance';
import Loading from './components/Loading';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

// App wrapper component with loading state
// eslint-disable-next-line @typescript-eslint/no-explicit-any
const AppWrapper = ({ App, props }: { App: any; props: any }) => {
    const [isLoading, setIsLoading] = useState(true);

    useEffect(() => {
        // Wait for the page to be fully loaded
        const handleLoad = () => {
            // Add a small delay to ensure smooth transition
            setTimeout(() => {
                setIsLoading(false);
            }, 300);
        };

        // Check if page is already loaded
        if (document.readyState === 'complete') {
            handleLoad();
        } else {
            window.addEventListener('load', handleLoad);
        }

        return () => {
            window.removeEventListener('load', handleLoad);
        };
    }, []);

    if (isLoading) {
        return <Loading message="Chargement de l'application..." />;
    }

    return <App {...props} />;
};

createInertiaApp({
    title: (title) => title ? `${title} - ${appName}` : appName,
    resolve: (name) => resolvePageComponent(`./pages/${name}.tsx`, import.meta.glob('./pages/**/*.tsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<AppWrapper App={App} props={props} />);
    },
    progress: {
        delay: 250,
        color: '#131537',
        includeCSS: true,
        showSpinner: true,
    },
});

// This will set light / dark mode on load...
initializeTheme();
