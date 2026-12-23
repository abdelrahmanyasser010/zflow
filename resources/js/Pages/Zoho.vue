<script setup>
import { ref, computed } from 'vue';
import Container from '../Components/layout/Container.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import ProductCard from '../Components/products/ProductCard.vue';
import BundleCard from '../Components/products/BundleCard.vue';
import { useI18n } from '../composables/useI18n';
import { productCategories, productBundles } from '../data/products';

// Premium Zoho products directory: hero + live search, category filters,
// featured enterprise suites and the individual-applications grid — all from
// the single product catalog in data/products.js (the same source the navbar
// mega menu uses). Card actions lead to the official Zoho product pages until
// ZFlow publishes its own detail pages.
const { t } = useI18n();

// Flat, de-duplicated app list; an app listed under several categories keeps
// all of them so filtering matches every membership.
const allApps = computed(() => {
  const byKey = new Map();
  for (const cat of productCategories) {
    for (const p of cat.products) {
      const entry = byKey.get(p.key) ?? { ...p, cats: [] };
      if (!entry.cats.includes(cat.key)) entry.cats.push(cat.key);
      byKey.set(p.key, entry);
    }
  }
  return [...byKey.values()];
});

const search = ref('');
const activeCategory = ref('all');
const categories = ['all', ...productCategories.map((c) => c.key)];

const filteredApps = computed(() => {
  const q = search.value.trim().toLowerCase();
  return allApps.value.filter((app) =>
    (activeCategory.value === 'all' || app.cats.includes(activeCategory.value))
    && (!q || app.name.toLowerCase().includes(q)),
  );
});
const showBundles = computed(() => activeCategory.value === 'all' && !search.value.trim());

const categoryLabel = (app) => t('nav.products_menu.categories.' + app.cats[0]);

const reset = () => { search.value = ''; activeCategory.value = 'all'; };
</script>

<template>

  <!-- Hero: what the ecosystem is + fast search -->
  <section class="bg-brand-dark text-white">
    <Container class="py-14 sm:py-20">
      <div class="max-w-3xl">
        <p class="inline-flex items-center gap-2 rounded-full border border-accent/50 px-3 py-1 text-sm text-accent">
          <span class="h-2 w-2 rounded-full bg-accent" aria-hidden="true"></span>{{ t('catalog.hero_badge') }}
        </p>
        <h1 class="mt-5 text-4xl font-extrabold leading-tight tracking-tight rtl:tracking-normal sm:text-5xl">{{ t('catalog.hero_title') }}</h1>
        <p class="mt-5 text-lg leading-relaxed text-slate-300">{{ t('catalog.hero_sub') }}</p>
        <p class="mt-4 text-sm font-semibold text-accent-400">
          {{ t('catalog.hero_stats').replace(':count', allApps.length).replace(':bundles', productBundles.length) }}
        </p>
      </div>

      <div class="mt-8 max-w-xl">
        <label for="app-search" class="sr-only">{{ t('catalog.search_label') }}</label>
        <div class="relative">
          <svg class="pointer-events-none absolute start-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
          <input
            id="app-search"
            v-model="search"
            type="search"
            :placeholder="t('catalog.search_ph')"
            class="w-full rounded-full border border-white/20 bg-white/10 py-3.5 pe-12 ps-12 text-white placeholder:text-slate-400 transition focus:border-accent focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-accent/40"
          />
          <button
            v-if="search"
            type="button"
            class="absolute end-3 top-1/2 -translate-y-1/2 rounded-full p-1.5 text-slate-400 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            :aria-label="t('catalog.search_clear')"
            @click="search = ''"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
          </button>
        </div>
      </div>
    </Container>
  </section>

  <!-- Filters + suites + applications -->
  <section class="bg-surface">
    <Container class="py-10 sm:py-14">
      <!-- Category filters -->
      <div class="flex flex-wrap items-center gap-2" role="group" :aria-label="t('catalog.filters_label')">
        <button
          v-for="c in categories"
          :key="c"
          type="button"
          class="rounded-full border px-4 py-1.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
          :class="activeCategory === c
            ? 'border-accent bg-accent/10 text-accent-700 dark:text-accent-300'
            : 'border-line bg-card text-body hover:border-accent/50 hover:text-heading'"
          :aria-pressed="activeCategory === c"
          @click="activeCategory = c"
        >
          {{ c === 'all' ? t('catalog.filters_all') : t('nav.products_menu.categories.' + c) }}
        </button>
        <span class="ms-auto text-sm text-muted" aria-live="polite">{{ t('catalog.count').replace(':count', filteredApps.length) }}</span>
      </div>

      <!-- Featured enterprise suites (shown while browsing all apps) -->
      <template v-if="showBundles">
        <div class="mt-12">
          <h2 class="text-2xl font-bold text-heading">{{ t('catalog.bundles_title') }}</h2>
          <p class="mt-2 max-w-2xl text-body">{{ t('catalog.bundles_sub') }}</p>
          <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="(b, i) in productBundles" :key="b.key" v-reveal="(i % 3) * 90">
              <BundleCard :bundle="b" />
            </div>
          </div>
        </div>

        <h2 class="mt-14 text-2xl font-bold text-heading">{{ t('catalog.apps_title') }}</h2>
        <p class="mt-2 max-w-2xl text-body">{{ t('catalog.apps_sub') }}</p>
      </template>

      <!-- Applications grid -->
      <div v-if="filteredApps.length" class="mt-6 grid gap-3 min-[360px]:grid-cols-2 sm:gap-5 lg:grid-cols-3">
        <div v-for="(app, i) in filteredApps" :key="app.key" v-reveal="(i % 3) * 90">
          <ProductCard :app="app" :category-label="categoryLabel(app)" />
        </div>
      </div>

      <!-- Empty state -->
      <div v-else class="mt-14 rounded-2xl border border-dashed border-line bg-card/50 px-6 py-16 text-center" role="status">
        <svg class="mx-auto h-10 w-10 text-muted" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
        <h3 class="mt-4 text-lg font-bold text-heading">{{ t('catalog.empty_title') }}</h3>
        <p class="mt-1 text-body">{{ t('catalog.empty_desc') }}</p>
        <button type="button" class="btn btn-outline btn-sm mt-5 rounded-full" @click="reset">{{ t('catalog.empty_reset') }}</button>
      </div>
    </Container>
  </section>

  <CtaBanner />
</template>
