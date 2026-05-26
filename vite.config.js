import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    server: {
        hmr: {
            host: 'localhost',
        },
    },
    build: {
        rollupOptions: {
            output: {
                manualChunks(id) {
                    if (id.includes('node_modules/@fullcalendar')) {
                        return 'vendor-fullcalendar';
                    }
                    if (id.includes('node_modules/chart.js') || id.includes('node_modules/chart.js/auto')) {
                        return 'vendor-chartjs';
                    }
                    if (id.includes('node_modules/leaflet')) {
                        return 'vendor-leaflet';
                    }
                    if (id.includes('node_modules/sweetalert2')) {
                        return 'vendor-sweetalert';
                    }
                    if (id.includes('node_modules/alpinejs')) {
                        return 'vendor-alpine';
                    }
                    if (id.includes('node_modules')) {
                        return 'vendor';
                    }
                },
            },
        },
    },
});
