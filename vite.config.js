import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite'
export default defineConfig({
    plugins: [
        tailwindcss(),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',

                'resources/js/notifications.js',
                'resources/js/notifications-page.js',
                'resources/js/statistiques.js',
                'resources/css/statistiques.css'
            ],
            refresh: true,
        }),
    ],
});
