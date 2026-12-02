import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // Semua file yang dipanggil lewat @vite(...) di view harus terdaftar di sini,
            // kalau tidak `npm run build` akan menghasilkan error "Unable to locate file in Vite manifest".
            input: [
                'resources/css/app.css',
                'resources/css/admin/admin.css',
                'resources/css/auth/forgot.css',
                'resources/css/auth/login.css',
                'resources/css/auth/register.css',
                'resources/js/app.js',
                'resources/js/feature.js',
                'resources/js/auth/login.js',
                'resources/js/auth/register.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        // Agar bisa diakses dari luar container (Podman)
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        hmr: { host: 'localhost' },
        watch: {
            ignored: ['**/storage/framework/views/**'],
            // Bind mount Podman di Windows/macOS tidak meneruskan event file; aktifkan polling
            usePolling: process.env.VITE_USE_POLLING === 'true',
        },
    },
});
