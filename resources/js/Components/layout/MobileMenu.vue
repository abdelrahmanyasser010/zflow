<script setup>
import FamilyLinks from '../services/FamilyLinks.vue';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Container from './Container.vue';
import { useI18n } from '../../composables/useI18n';
import { openBooking } from '../../booking';
import { aboutMenu, solutionsMenu } from '../../data/navigation';
import { productCategories, productBundles } from '../../data/products';
import { resolveTabKey } from '../../navTabs';

const { t, url } = useI18n();
const page = usePage();

const open = ref(false);
// Accordion state: one expanded section, one expanded product category.
const section = ref(null);
const category = ref(null);
// Product family tabs: services | products
const family = ref('services');
const root = ref(null);
const button = ref(null);

const close = () => { open.value = false; section.value = null; category.value = null; };
const toggleSection = (k) => { section.value = section.value === k ? null : k; category.value = null; };
const toggleCategory = (k) => { category.value = category.value === k ? null : k; };

// Document level handling is limited to Escape; arrow keys are handled by the
// Solutions tablist itself so they never fire while focus is elsewhere.
const onDocumentKeydown = (e) => {
  if (e.key === 'Escape' && open.value) { close(); button.value?.focus(); }
};
// Arrow keys only apply to the family tabs, and only while one of them has focus.
const onTablistKeydown = (e) => {
  const target = e.target;
  if (!target || target.getAttribute?.('role') !== 'tab') return;
  const next = resolveTabKey(families.value.map((f) => f.key), target.dataset.tabKey || family.value, e.key);
  if (!next) return;
  e.preventDefault();
  e.stopPropagation();
  selectFamily(next);
  document.getElementById(`mobile-solutions-tab-${next}`)?.focus();
};
const onPointerDown = (e) => {
  if (open.value && !root.value?.contains(e.target)) close();
};

// Listeners exist only while the menu is open.
watch(open, (v) => {
  document[v ? 'addEventListener' : 'removeEventListener']('keydown', onDocumentKeydown);
  document[v ? 'addEventListener' : 'removeEventListener']('pointerdown', onPointerDown);
});
// Close after Inertia navigations.
watch(() => page.url, close);
onBeforeUnmount(() => {
  document.removeEventListener('keydown', onDocumentKeydown);
  document.removeEventListener('pointerdown', onPointerDown);
});

const mainLinkClass = 'block rounded-lg px-3 py-2.5 font-semibold text-slate-200 transition hover:bg-white/5 hover:text-white';
const subLinkClass = 'block rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white';
const accordionBtnClass = 'flex w-full items-center justify-between rounded-lg px-3 py-2.5 font-semibold text-slate-200 transition hover:bg-white/5 hover:text-white';
const families = computed(() => [
  { key: 'services', label: t('nav.solutions_menu.services_label') },
  { key: 'products', label: t('nav.solutions_menu.products_label') },
]);
const selectFamily = (f) => { family.value = f; if (f === 'products') category.value = productCategories[0].key; };
</script>

<template>
  <div ref="root" class="xl:hidden">
    <button
      ref="button"
      type="button"
      :aria-expanded="open"
      aria-controls="mobile-menu"
      :aria-label="t('nav.menu')"
      class="grid h-11 w-11 place-items-center rounded-md text-slate-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
      @click.stop="open = !open"
    >
      <svg v-if="!open" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      <svg v-else class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>

    <div id="mobile-menu" v-show="open" class="absolute inset-x-0 top-full mt-2 max-h-[calc(100dvh-6rem)] overflow-y-auto rounded-2xl border border-white/10 bg-brand-dark shadow-2xl shadow-brand-950/60">
      <Container>
        <ul class="space-y-0.5 py-3">
          <li><Link :href="url()" :class="mainLinkClass" @click="close">{{ t('nav.home') }}</Link></li>

          <!-- About Us -->
          <li>
            <button type="button" :class="accordionBtnClass" :aria-expanded="section === 'about'" aria-controls="mm-about" @click="toggleSection('about')">
              {{ t('nav.about') }}
              <svg class="h-4 w-4 text-slate-500 transition-transform" :class="section === 'about' && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
            </button>
            <ul id="mm-about" v-show="section === 'about'" class="ms-2 space-y-0.5 border-s border-white/10 ps-2">
              <li v-for="item in aboutMenu" :key="item.key">
                <Link :href="url(item.path)" :class="subLinkClass" @click="close">{{ t('nav.menus.about.' + item.key) }}</Link>
              </li>
            </ul>
          </li>

          <!-- Solutions (unified: Services + Products tabs) -->
          <li>
            <button type="button" :class="accordionBtnClass" :aria-expanded="section === 'solutions'" aria-controls="mm-solutions" @click="toggleSection('solutions')">
              {{ t('nav.solutions') }}
              <svg class="h-4 w-4 text-slate-500 transition-transform" :class="section === 'solutions' && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
            </button>
            <div id="mm-solutions" v-show="section === 'solutions'" class="ms-2 border-s border-white/10 ps-2">
              <!-- Family tabs: Services | Products -->
              <div class="flex gap-1 border-b border-white/10 pb-2" role="tablist" :aria-label="t('nav.solutions')" @keydown="onTablistKeydown">
                <button
                  v-for="f in families"
                  :key="f.key"
                  type="button"
                  role="tab"
                  class="rounded-lg px-3 py-1.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                  :class="family === f.key ? 'text-white' : 'text-slate-400 hover:text-white'"
                  :aria-selected="family === f.key"
                  :aria-controls="`mobile-solutions-panel-${f.key}`"
                  :id="`mobile-solutions-tab-${f.key}`"
                  :data-tab-key="f.key"
                  :tabindex="family === f.key ? 0 : -1"
                  @click="selectFamily(f.key)"
                >{{ f.label }}</button>
              </div>

              <!-- Services Family -->
              <div role="tabpanel" :id="`mobile-solutions-panel-services`" aria-labelledby="mobile-solutions-tab-services" :hidden="family !== 'services'">
                <FamilyLinks class="mt-3 text-slate-100" @navigate="close" />
                <template v-for="g in solutionsMenu" :key="g.key">
                  <p class="px-3 pb-1 pt-3 text-xs font-bold uppercase tracking-wider text-slate-400 rtl:tracking-normal">{{ t(g.heading) }}</p>
                  <ul class="space-y-0.5">
                    <li v-for="item in g.items" :key="g.key + '-' + item.key">
                      <Link :href="url(item.path)" :class="subLinkClass" @click="close">{{ t(item.label) }}</Link>
                    </li>
                  </ul>
                </template>

                <!-- CTA to explore all services -->
                <div class="pt-2 pb-1">
                  <Link :href="url('/services')" :class="mainLinkClass" @click="close">
                    {{ t('solutions.explore_services') }}
                    <svg class="h-3.5 w-3.5 rtl:-scale-x-100 ml-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                  </Link>
                </div>
              </div>

              <!-- Products Family -->
              <div role="tabpanel" :id="`mobile-solutions-panel-products`" aria-labelledby="mobile-solutions-tab-products" :hidden="family !== 'products'">
                <!-- Category selector -->
                <ul class="space-y-0.5 pt-2" :aria-label="t('nav.products')">
                  <li v-for="cat in productCategories" :key="cat.key">
                    <button
                      type="button"
                      class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold transition hover:bg-white/5 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                      :class="cat.key === category ? 'text-white' : 'text-slate-400 hover:text-white'"
                      :aria-expanded="category === cat.key"
                      :aria-controls="'mm-cat-' + cat.key"
                      @click="toggleCategory(cat.key)"
                    >
                      {{ t('nav.products_menu.categories.' + cat.key) }}
                      <svg class="h-3.5 w-3.5 text-slate-500 transition-transform" :class="category === cat.key && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <ul v-show="category === cat.key" :id="'mm-cat-' + cat.key" class="ms-2 space-y-0.5 border-s border-white/10 ps-2">
                      <li v-for="p in cat.products" :key="p.key">
                        <Link :href="url(p.path ?? '/zoho')" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400" @click="close">
                          <span v-if="p.icon" class="flex h-6 w-6 shrink-0 items-center justify-center overflow-hidden rounded-md bg-white p-1 ring-1 ring-black/5">
                            <img :src="p.icon" alt="" loading="lazy" width="16" height="16" class="h-4 w-4" />
                          </span>
                          <span v-else class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-[9px] font-extrabold tracking-tight text-white" :style="{ backgroundColor: p.color }" aria-hidden="true">{{ p.abbr }}</span>
                          {{ p.name }}
                        </Link>
                      </li>
                    </ul>
                  </li>
                </ul>

                <!-- Bundles -->
                <div class="pt-3">
                  <p class="px-3 pb-1 text-xs font-bold uppercase tracking-wider text-slate-400 rtl:tracking-normal">{{ t('catalog.bundles_title') }}</p>
                  <ul class="grid grid-cols-2 gap-2">
                    <li v-for="b in productBundles" :key="b.key">
                      <a
                        :href="b.site"
                        target="_blank"
                        rel="noopener"
                        class="flex items-center gap-2 rounded-lg border border-white/10 bg-white/5 p-2 transition hover:border-accent/50 hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                      >
                        <img :src="b.icon" :alt="b.name" loading="lazy" width="20" height="20" class="h-4 w-4 shrink-0" />
                        <span class="text-sm font-medium text-slate-300 truncate">{{ b.name }}</span>
                      </a>
                    </li>
                  </ul>
                </div>

                <!-- CTA to explore all Zoho products -->
                <div class="pt-2">
                  <Link :href="url('/zoho')" :class="mainLinkClass" @click="close">
                    {{ t('nav.products_menu.explore') }}
                    <svg class="h-3.5 w-3.5 rtl:-scale-x-100 ml-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
                  </Link>
                </div>
              </div>
            </div>
          </li>

          <li><Link :href="url('/portfolio')" :class="mainLinkClass" @click="close">{{ t('nav.portfolio') }}</Link></li>
          <li><Link :href="url('/resources')" :class="mainLinkClass" @click="close">{{ t('nav.resources') }}</Link></li>
          <li><Link :href="url('/contact')" :class="mainLinkClass" @click="close">{{ t('nav.contact') }}</Link></li>

          <li class="pt-2">
            <button type="button" class="btn w-full rounded-full bg-accent-500 text-brand-950 hover:bg-accent-400 focus-visible:outline-accent-400" @click="close(); button?.focus(); openBooking()">{{ t('nav.cta') }}</button>
          </li>
        </ul>
      </Container>
    </div>
  </div>
</template>
