import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        // Dev-only: serve a friendly page at localhost:5173/ so it doesn’t 404
        {
            name: 'vite-dev-landing',
            configureServer(server) {
                server.middlewares.use((req, res, next) => {
                    if (req.url === '/' || req.url === '/index.html') {
                        res.setHeader('Content-Type', 'text/html');
                        res.end(`
<!DOCTYPE html>
<html>
<head><title>Vite dev server</title></head>
<body style="font-family: system-ui; max-width: 40rem; margin: 4rem auto; padding: 1rem;">
  <h1>Vite dev server</h1>
  <p>This is the asset server for the Laravel app. Use the app at:</p>
  <p><a href="http://localhost:8000" style="font-size: 1.25rem;">http://localhost:8000</a></p>
  <p>Keep this terminal running while you use the app.</p>
</body>
</html>`);
                        return;
                    }
                    next();
                });
            },
        },
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
});
