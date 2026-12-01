import '@mantine/core/styles.css';
import '@mantine/notifications/styles.css';

import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';

import {
    createInertiaApp,
} from '@inertiajs/react';

import {
    MantineProvider,
    createTheme,
} from '@mantine/core';

import {
    Notifications,
} from '@mantine/notifications';

const theme = createTheme({
    primaryColor: 'blue',

    fontFamily: 'Inter, sans-serif',

    defaultRadius: 'md',

    cursorType: 'pointer',
});

createInertiaApp({
    resolve: (name) => {
        const pages = import.meta.glob('./pages/**/*.tsx', {
            eager: true,
        });

        return pages[`./pages/${name}.tsx`];
    },

    setup({ el, App, props }) {
        createRoot(el).render(
            <StrictMode>
                <MantineProvider theme={theme}>
                    <Notifications position="top-right" />

                    <App {...props} />
                </MantineProvider>
            </StrictMode>,
        );
    },

    progress: {
        color: '#228be6',
    },
});
