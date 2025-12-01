import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // TAMBAHKAN 2 BARIS INI:
                'resources/css/welcome-custom.css',
                'resources/js/welcome-custom.js',

                // TAMBAHKAN DUA INI:
                'resources/css/dashboard.css',
                'resources/js/dashboard.js',
            ],
            refresh: true,
        }),
    ],
});