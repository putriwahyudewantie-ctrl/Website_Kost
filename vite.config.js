import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/bootstrap.css',
                'resources/js/app.js',
                'resources/css/admin/layouts/app.css',
                'resources/css/admin/dashboard.css',
                'resources/css/admin/penghuni/index.css',
                'resources/css/owner/dashboard.css',
                'resources/css/owner/persetujuan-perubahan/index.css',
                'resources/css/tenant/dashboard.css',
                'resources/css/tenant/mobile-menu.css',
                'resources/css/tenant/login.css',
                'resources/css/tenant/header.css',
                'resources/css/tenant/register.css',
                'resources/css/tenant/complaints/create.css',
                'resources/css/tenant/complaints/index.css',
                'resources/css/tenant/profile/index.css',
                'resources/css/tenant/rooms/index.css',
            ],
            refresh: true,
        }),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
