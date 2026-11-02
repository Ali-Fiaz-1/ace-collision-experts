import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/site.css',
                'resources/js/site.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            // "ACE -assets" holds source photos/videos for content work, not
            // app source - and in-progress browser downloads there
            // (*.crdownload) crash the watcher with EBUSY. Vite doesn't need
            // to watch it at all.
            ignored: ['**/ACE -assets/**'],
        },
    },
});
