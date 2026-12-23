<script setup>
import FamilyLinks from '../services/FamilyLinks.vue';
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import { solutionsMenu } from '../../data/navigation';
import { productCategories, productBundles } from '../../data/products';
import { resolveTabKey } from '../../navTabs';

const { t, url, page } = useI18n();

// Zoho product family tabs
const family = ref('services'); // 'services' | 'products'
const families = computed(() => [
  { key: 'services', label: t('nav.solutions_menu.services_label') },
  { key: 'products', label: t('nav.solutions_menu.products_label') },
]);

// Active category for products family
const activeKey = ref(productCategories[0].key);
const activeCategory = computed(() => productCategories.find((c) => c.key === activeKey.value) ?? productCategories[0]);

const selectFamily = (f) => {
  family.value = f;
  if (f === 'products') activeKey.value = productCategories[0].key;
};

// Keyboard navigation for tabs: arrow keys only act while a family tab has
// focus, and focus follows the selection.
const handleTabKeydown = (e) => {
  const target = e.target;
  if (!target || target.getAttribute?.('role') !== 'tab') return;
  const next = resolveTabKey(families.value.map((f) => f.key), target.dataset.tabKey || family.value, e.key);
  if (!next) return;
  e.preventDefault();
  e.stopPropagation();
  selectFamily(next);
  document.getElementById(`desktop-solutions-tab-${next}`)?.focus();
};

const linkClass = 'block rounded-lg px-3 py-2 text-sm font-medium text-body transition hover:bg-elevated hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-500 dark:focus-visible:ring-accent-400';
const headerClass = 'flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal';
const capabilityGroups = solutionsMenu;

// Published ZFlow detail pages (from config/products.php via shared props)
const publishedDetailPages = computed(() => page.props.productPages ?? []);
</script>

<template>
  <div class="flex min-h-[19rem] flex-col">
    <!-- Family tabs: Services vs Products -->
    <div class="flex gap-1.5 border-b border-line/50 bg-elevated/30 p-2.5" role="tablist" :aria-label="t('nav.solutions')" @keydown="handleTabKeydown">
      <button
        v-for="f in families"
        :key="f.key"
        type="button"
        role="tab"
        class="rounded-lg px-3.5 py-1.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
        :class="family === f.key ? 'bg-card text-heading ring-1 ring-line' : 'text-body hover:bg-elevated hover:text-heading'"
        :aria-selected="family === f.key"
        :aria-controls="`desktop-solutions-panel-${f.key}`"
        :id="`desktop-solutions-tab-${f.key}`"
        :data-tab-key="f.key"
        :tabindex="family === f.key ? 0 : -1"
        @click="selectFamily(f.key)"
        @pointerenter="selectFamily(f.key)"
        @focus="selectFamily(f.key)"
      >{{ f.label }}</button>
    </div>

    <!-- Services Family Panel -->
    <div role="tabpanel" id="desktop-solutions-panel-services" aria-labelledby="desktop-solutions-tab-services" :hidden="family !== 'services'">
      <FamilyLinks class="mx-auto max-w-5xl px-6 pt-4 text-heading" />
      <div class="mx-auto grid max-w-5xl grid-cols-1 gap-x-0 gap-y-6 px-6 py-6 md:grid-cols-3 md:gap-x-7">
        <div v-for="g in capabilityGroups" :key="g.key" class="min-w-0" :class="g.key !== 'zoho' && 'border-s border-line md:ps-7'">
          <p :class="headerClass">
            <svg v-if="g.key === 'zoho'" class="h-3.5 w-3.5 shrink-0 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 9 5-9 5-9-5 9-5Zm9 9-9 5-9-5m18 4-9 5-9-5"/></svg>
            <svg v-else-if="g.key === 'software'" class="h-3.5 w-3.5 shrink-0 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m8 7-5 5 5 5m8-10 5 5-5 5m-2-14-4 18"/></svg>
            <svg v-else class="h-3.5 w-3.5 shrink-0 text-accent-600 dark:text-accent-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="7" rx="1.5"/><rect x="3" y="13" width="18" height="7" rx="1.5"/><path stroke-linecap="round" d="M7 7.5h.01M7 16.5h.01"/></svg>
            {{ t(g.heading) }}
          </p>
          <ul class="mt-2.5 space-y-0.5">
            <li v-for="item in g.items" :key="g.key + '-' + item.key">
              <Link :href="url(item.path)" :class="linkClass">{{ t(item.label) }}</Link>
            </li>
          </ul>
        </div>
      </div>

      <!-- Footer: CTA to explore all services -->
      <div class="mx-auto max-w-5xl px-6 pb-6">
        <Link :href="url('/services')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-600 dark:text-accent-400 transition hover:text-accent-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">
          {{ t('solutions.explore_services') }}
          <svg class="h-3.5 w-3.5 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
        </Link>
      </div>
    </div>

    <!-- Products Family Panel -->
    <div role="tabpanel" id="desktop-solutions-panel-products" aria-labelledby="desktop-solutions-tab-products" :hidden="family !== 'products'">
      <div class="flex flex-col flex-1">
        <div class="flex flex-1">
          <!-- Category selector -->
          <ul class="w-60 shrink-0 space-y-0.5 border-e border-line bg-elevated/30 p-3" :aria-label="t('nav.products')">
            <li v-for="cat in productCategories" :key="cat.key">
              <button
                type="button"
                class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-start text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                :class="cat.key === activeKey ? 'bg-card text-heading ring-1 ring-line' : 'text-body hover:bg-elevated hover:text-heading'"
                :aria-pressed="cat.key === activeKey"
                @pointerenter="activeKey = cat.key"
                @focus="activeKey = cat.key"
                @click="activeKey = cat.key"
              >
                {{ t('nav.products_menu.categories.' + cat.key) }}
                <svg class="h-3.5 w-3.5 shrink-0 opacity-50 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
              </button>
            </li>
          </ul>

          <!-- Products of the active category -->
          <div class="flex flex-1 flex-col p-5 min-w-0">
            <ul class="grid flex-1 content-start grid-cols-3 gap-1.5">
              <li v-for="p in activeCategory.products" :key="p.key">
                <Link
                  :href="publishedDetailPages.includes(p.key) ? url(p.path) : url('/zoho')"
                  class="group flex h-full items-center gap-3 rounded-lg border border-transparent px-3 py-2.5 transition hover:border-line hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                >
                  <span
                    v-if="p.icon"
                    class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-card p-1.5 ring-1 ring-line/50 transition-transform duration-200 group-hover:-translate-y-0.5"
                  >
                    <img :src="p.icon" alt="" loading="lazy" width="24" height="24" class="h-6 w-6" />
                  </span>
                  <span v-else class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[11px] font-extrabold tracking-tight text-white transition-transform duration-200 group-hover:-translate-y-0.5" :style="{ backgroundColor: p.color }" aria-hidden="true">{{ p.abbr }}</span>
                  <span class="flex-1 text-sm font-semibold text-body transition group-hover:text-heading">{{ p.name }}</span>
                  <svg
                    class="h-3.5 w-3.5 shrink-0 -translate-x-1 text-accent-400 opacity-0 transition-all duration-200 rtl:translate-x-1 rtl:-scale-x-100 group-hover:translate-x-0 group-hover:opacity-100"
                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"
                  ><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </Link>
              </li>
            </ul>
          </div>
        </div>

        <!-- Bundles section -->
        <div class="mx-auto max-w-5xl px-6 py-4 border-t border-line">
          <p class="mb-2 text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal">{{ t('catalog.bundles_title') }}</p>
          <ul class="grid grid-cols-2 gap-2 sm:grid-cols-3 md:grid-cols-6">
            <li v-for="b in productBundles" :key="b.key">
              <a
                :href="b.site"
                target="_blank"
                rel="noopener"
                class="group flex h-full items-center justify-center gap-2 rounded-lg border border-line bg-elevated/30 p-3 transition hover:border-accent/50 hover:bg-elevated focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
              >
                <img :src="b.icon" :alt="b.name" loading="lazy" width="24" height="24" class="h-5 w-5 shrink-0" />
                <span class="text-sm font-medium text-body truncate group-hover:text-heading">{{ b.name }}</span>
              </a>
            </li>
          </ul>
        </div>

        <!-- Footer: CTA to explore all Zoho products -->
        <div class="mx-auto max-w-5xl px-6 pb-6">
          <Link :href="url('/zoho')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-600 dark:text-accent-400 transition hover:text-accent-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">
            {{ t('nav.products_menu.explore') }}
            <svg class="h-3.5 w-3.5 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
          </Link>
        </div>
      </div>
    </div>
  </div>
</template>