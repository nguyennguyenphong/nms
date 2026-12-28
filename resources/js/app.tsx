import { StrictMode } from 'react';
import { createRoot, hydrateRoot } from 'react-dom/client';

import {
    createInertiaApp,
    type ResolvedComponent,
} from '@inertiajs/react';

import AppProviders, {
    type PublicSystemSettings,
} from '@/shared/providers/AppProviders';
import { reportWebVitals } from '@/shared/performance/reportWebVitals';

const pages = import.meta.glob<{ default: ResolvedComponent }>('./pages/**/*.tsx');

createInertiaApp({
    resolve: async (name) => {
        const page = pages[`./pages/${name}.tsx`];

        if (!page) {
            throw new Error(`Unknown Inertia page: ${name}`);
        }

        return (await page()).default;
    },

    setup({ el, App, props }) {
        const initialSystemSettings = props.initialPage.props
            .systemSettings as PublicSystemSettings | undefined;
        const initialIsAdmin = props.initialPage.component.startsWith('admin/');
        const locale = props.initialPage.props.locale as string | undefined;
        const app = (
            <StrictMode>
                <AppProviders
                    locale={locale}
                    initialSystemSettings={initialSystemSettings}
                    initialIsAdmin={initialIsAdmin}
                >
                    <App {...props} />
                </AppProviders>
            </StrictMode>
        );

        if (el.dataset.serverRendered === 'true') {
            hydrateRoot(el, app);
        } else {
            createRoot(el).render(app);
        }

        if (
            typeof window !== 'undefined' &&
            (import.meta.env.DEV || import.meta.env.VITE_REPORT_WEB_VITALS === 'true')
        ) {
            reportWebVitals();
        }
    },

    progress: {
        color: '#228be6',
    },
});
