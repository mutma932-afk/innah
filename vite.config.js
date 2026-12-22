import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['public/css/sisabagi.css', 'public/js/sisabagi.js'],
            refresh: true,
        }),
    ],
});
