
import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    server: {
        host: "0.0.0.0",
        watch: {
            usePolling: true,
            interval: 1000,
            ignored: [
                "**/storage/framework/views/**",
                "**/storage/logs/**",
                "**/bootstrap/cache/**",
            ],
        },
        hmr: {
            host: "localhost",
        },
    },
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: ["resources/views/**"],
        }),
    ],
});
