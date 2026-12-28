import { createInertiaApp, type ResolvedComponent } from '@inertiajs/react';
import createServer from '@inertiajs/react/server';
import { renderToString } from 'react-dom/server';

import AppProviders, {
    type PublicSystemSettings,
} from '@/shared/providers/AppProviders';

const pages = import.meta.glob<{ default: ResolvedComponent }>('./pages/**/*.tsx');

createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        resolve: async (name) => {
            const loader = pages[`./pages/${name}.tsx`];

            if (!loader) {
                throw new Error(`Unknown Inertia page: ${name}`);
            }

            return (await loader()).default;
        },
        setup: ({ App, props }) => {
            const initialSystemSettings = props.initialPage.props
                .systemSettings as PublicSystemSettings | undefined;
            const initialIsAdmin =
                props.initialPage.component.startsWith('admin/');
            const locale = props.initialPage.props.locale as
                | string
                | undefined;

            return (
                <AppProviders
                    locale={locale}
                    initialSystemSettings={initialSystemSettings}
                    initialIsAdmin={initialIsAdmin}
                >
                    <App {...props} />
                </AppProviders>
            );
        },
    }),
);
