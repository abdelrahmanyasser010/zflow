<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import { productCategories } from '../../data/products';
import { zflowProducts } from '../../data/zflow-products';

// Products mega menu. Two product families:
//   "Zoho Ecosystem"  — Zoho SaaS applications (existing category rail + grid).
//   "ZFlow Software"  — ZFlow's own packaged products (see data/zflow-products.js).
// The ZFlow family tab only renders when real products exist, so the public
// menu never shows an empty directory. Bespoke development is a SOLUTION —
// the footer link routes there instead of faking a product.
const { t, url } = useI18n();

const hasZflow = computed(() => zflowProducts.length > 0);
const family = ref('zoho'); // 'zoho' | 'zflow'
const families = computed(() => [
  { key: 'zoho', label: t('nav.products_menu.zoho_family') },
  { key: 'zflow', label: t('nav.products_menu.zflow_family') },
]);

// Category selector on one side, the active category's products as an
// app-directory-style icon grid on the other. Switching switches on
// hover/focus/tap — content stays mounted only for the active category to
// keep the tab order clean.
const activeKey = ref(productCategories[0].key);
const activeCategory = computed(() => productCategories.find((c) => c.key === activeKey.value) ?? productCategories[0]);

const zflowCats = computed(() => {
  const order = [];
  const map = {};
  for (const p of zflowProducts) {
    if (!map[p.category]) { map[p.category] = []; order.push(p.category); }
    map[p.category].push(p);
  }
  return order.map((c) => ({ key: c, label: c, products: map[c] }));
});
const zflowKey = ref('');
const activeZflowCat = computed(() => zflowCats.value.find((c) => c.key === zflowKey.value) ?? zflowCats.value[0] ?? { products: [] });

const selectFamily = (f) => {
  family.value = f;
  if (f === 'zoho') activeKey.value = productCategories[0].key;
  else zflowKey.value = zflowCats.value[0]?.key ?? '';
};
</script>

<template>
  <div class="flex min-h-[19rem] flex-col">
    <!-- Product family selection (only when ZFlow products exist) -->
    <div v-if="hasZflow" class="flex gap-1.5 border-b border-white/10 bg-white/[0.03] p-2.5" role="tablist" :aria-label="t('nav.products')">
      <button
        v-for="f in families"
        :key="f.key"
        type="button"
        role="tab"
        class="rounded-lg px-3.5 py-1.5 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
        :class="family === f.key ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
        :aria-selected="family === f.key"
        @click="selectFamily(f.key)"
        @pointerenter="selectFamily(f.key)"
        @focus="selectFamily(f.key)"
      >{{ f.label }}</button>
    </div>

    <div class="flex flex-1">
      <template v-if="family === 'zoho'">
      <!-- Category selector -->
      <ul class="w-60 shrink-0 space-y-0.5 border-e border-white/10 bg-white/[0.03] p-3" :aria-label="t('nav.products')">
        <li v-for="cat in productCategories" :key="cat.key">
          <button
            type="button"
            class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-start text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            :class="cat.key === activeKey ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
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
      <div class="flex flex-1 flex-col p-5">
        <ul class="grid flex-1 content-start grid-cols-3 gap-1.5">
          <li v-for="p in activeCategory.products" :key="p.key">
            <Link
              :href="url(p.path ?? '/zoho')"
              class="group flex h-full items-center gap-3 rounded-lg border border-transparent px-3 py-2.5 transition hover:border-white/10 hover:bg-white/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            >
              <!-- Official Zoho app icon on a light tile for contrast on the dark panel -->
              <span
                v-if="p.icon"
                class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-white p-1.5 ring-1 ring-black/5 transition-transform duration-200 group-hover:-translate-y-0.5"
              >
                <img :src="p.icon" alt="" loading="lazy" width="24" height="24" class="h-6 w-6" />
              </span>
              <span v-else class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[11px] font-extrabold tracking-tight text-white transition-transform duration-200 group-hover:-translate-y-0.5" :style="{ backgroundColor: p.color }" aria-hidden="true">{{ p.abbr }}</span>
              <span class="flex-1 text-sm font-semibold text-slate-300 transition group-hover:text-white">{{ p.name }}</span>
              <svg
                class="h-3.5 w-3.5 shrink-0 -translate-x-1 text-accent-400 opacity-0 transition-all duration-200 rtl:translate-x-1 rtl:-scale-x-100 group-hover:translate-x-0 group-hover:opacity-100"
                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"
              ><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
            </Link>
          </li>
        </ul>
      </div>
      </template>

      <!-- ZFlow packaged products (renders only with real data) -->
      <div v-else class="flex flex-1">
      <ul v-if="zflowCats.length" class="w-60 shrink-0 space-y-0.5 border-e border-white/10 bg-white/[0.03] p-3">
        <li v-for="cat in zflowCats" :key="cat.key">
          <button
            type="button"
            class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-start text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            :class="cat.key === zflowKey ? 'bg-white/10 text-white ring-1 ring-white/10' : 'text-slate-400 hover:bg-white/5 hover:text-white'"
            :aria-pressed="cat.key === zflowKey"
            @pointerenter="zflowKey = cat.key"
            @focus="zflowKey = cat.key"
            @click="zflowKey = cat.key"
          >
            {{ cat.label }}
            <svg class="h-3.5 w-3.5 shrink-0 opacity-50 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6l6 6-6 6"/></svg>
          </button>
        </li>
      </ul>
      <div class="flex flex-1 flex-col">
        <ul class="grid flex-1 content-start grid-cols-2 gap-2 p-5">
          <li v-for="p in activeZflowCat.products" :key="p.key">
            <Link
              :href="url(p.path)"
              class="group flex h-full flex-col gap-2 rounded-lg border border-white/10 p-4 transition hover:border-accent/50 hover:bg-white/5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            >
              <span class="flex items-center gap-3">
                <img v-if="p.icon" :src="p.icon" alt="" loading="lazy" width="32" height="32" class="h-8 w-8 shrink-0 rounded-lg" />
                <span class="text-sm font-semibold text-white">{{ p.name }}</span>
              </span>
              <span class="text-xs leading-relaxed text-slate-400">{{ p.desc }}</span>
              <span v-if="p.status && p.status !== 'available'" class="text-[11px] font-semibold uppercase tracking-wider text-accent-400 rtl:tracking-normal">{{ p.status }}</span>
            </Link>
          </li>
        </ul>
      </div>
    </div>
    </div>

    <!-- Contextual footer: full ecosystem + route to bespoke development -->
    <div class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-white/10 bg-white/[0.03] px-5 py-3">
      <Link :href="url('/zoho')" class="inline-flex items-center gap-1.5 text-sm font-semibold text-accent-400 transition hover:text-accent-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">
        {{ t('nav.products_menu.explore') }}
        <svg class="h-3.5 w-3.5 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6"/></svg>
      </Link>
      <Link :href="url('/services#sw-custom-software')" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-400 transition hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">
        {{ t('nav.products_menu.custom_lead') }}
        <span class="font-semibold text-slate-200 transition group-hover:text-white">{{ t('swdev.items.custom-software.title') }} →</span>
      </Link>
    </div>
  </div>
</template>
