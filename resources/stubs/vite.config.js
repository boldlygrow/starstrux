import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'node:path';
import fs from 'node:fs';
import { fileURLToPath } from 'node:url';
import tailwindcss from '@tailwindcss/vite';

// The project root. This file is an ES module, which has no __dirname.
const root = path.dirname(fileURLToPath(import.meta.url));

// Resolve the real filesystem path of boldlygrow/starstrux. When the
// package is symlinked into vendor/ for local development (CONTRIBUTING.md),
// Vite needs explicit fs.allow access to the symlink target outside the project.
const starstrux = path.resolve(root, 'vendor/boldlygrow/starstrux');
const starstruxReal = fs.existsSync(starstrux) ? fs.realpathSync(starstrux) : starstrux;

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        cors: true,
        fs: {
            allow: [
                root,
                starstruxReal,
            ],
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
