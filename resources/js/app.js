import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import AppLayout from './Layouts/AppLayout.vue';
import { vReveal } from './directives/reveal';
import PortfolioIndex from './Pages/Portfolio/Index.vue';
import PortfolioShow from './Pages/Portfolio/Show.vue';

// These entry points must resolve even when a running watcher missed new files.
const pages = {
  ...import.meta.glob(['./Pages/**/*.vue', '!./Pages/Portfolio/{Index,Show}.vue'], { eager: true, import: 'default' }),
  './Pages/Portfolio/Index.vue': PortfolioIndex,
  './Pages/Portfolio/Show.vue': PortfolioShow,
};

createInertiaApp({
  resolve: (name) => {
    const page = pages[`./Pages/${name}.vue`];
    if (!page) throw new Error('Missing Inertia page: ./Pages/' + name + '.vue');
    page.layout ??= AppLayout;
    return page;
  },
  setup({ el, App, props, plugin }) {
    createApp({ render: () => h(App, props) }).use(plugin).directive('reveal', vReveal).mount(el);
  },
});
