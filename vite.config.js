import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    base: './',

    plugins: [
        laravel({
            input: ['frontend/src/main.js'],
            refresh: true,
        }),
        tailwindcss(),
        vue(),
    ],

    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
