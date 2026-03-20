import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        // react() HARUS sebelum laravel() agar preamble terinjeksi dengan benar
        react(),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/js/landing.jsx',
            ],
            refresh: true,
        }),
    ],
    optimizeDeps: {
        include: ['react', 'react-dom', 'react-router-dom', 'react-helmet-async', 'axios'],
    },
});


