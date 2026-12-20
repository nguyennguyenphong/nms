import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import inertia from '@inertiajs/vite';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        inertia({
            ssr: {
                entry: 'resources/js/ssr.tsx',
                host: '127.0.0.1',
                port: 13714,
            },
        }),
        tailwindcss(),
    ],
    optimizeDeps: {
        include: [
            'react',
            'react-dom',
            '@inertiajs/react',
            '@mantine/core',
            '@mantine/hooks',
            '@mantine/dates',
            '@mantine/charts',
            '@mantine/dropzone',
            '@mantine/notifications',
            'mantine-datatable',
            '@tabler/icons-react',
            'recharts',
            'clsx',
            'dayjs',
        ],
    },
    server: {
        watch: {
            ignored: ['**/storage/**'],
        },
    },
    build: {
        rollupOptions: {
        onwarn(warning, warn) {
            if (warning.code === 'MODULE_LEVEL_DIRECTIVE') return;
            warn(warning);
        },
        },
    },
});
