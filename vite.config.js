import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/sass/main-style.scss',
                'resources/js/main-script.js'
            ],
            refresh: true,
        }),
    ],

    build: {
        rollupOptions: {
          output: {
            entryFileNames: `dist/[name].js`,
            chunkFileNames: `dist/[name].js`,
            assetFileNames: `dist/[name].[ext]`
          }
        }
      }
});
