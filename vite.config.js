import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      // full-reload on server-rendered/inertia-relevant file changes too
      // (refresh: true only covers the plugin defaults)
      refresh: ['resources/views/**', 'routes/**', 'lang/**', 'tailwind.config.js'],
    }),
    vue(),
  ],
});
