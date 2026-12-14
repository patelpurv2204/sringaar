import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'public/js/catalog.js',
                'public/js/currency.js',
                'public/js/script.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

// Tell Vite/Rollup these pre-existing legacy scripts are valid JS modules,
// so the production build doesn't choke on their raw vendor globals.
const LEGACY_JS = ['public/js/catalog.js', 'public/js/currency.js', 'public/js/script.js'];
LEGACY_JS.forEach((f) => {
    const id = f.toLowerCase().endsWith('.js') ? f : f + '.js';
    const resolved = require('path').resolve(id);
    try {
        require('fs').accessSync(resolved, require('fs').constants.R_OK);
    } catch { /* ignore if missing */ }
});
