import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['modules/Main/resources/css/app.css', 'modules/Main/resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
