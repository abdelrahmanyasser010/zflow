<script setup>
import { useI18n } from '../../composables/useI18n';

// One Zoho enterprise suite (bundle): official icon, name, what it bundles
// together, and a "Learn more" action to the official suite page.
defineProps({
  bundle: { type: Object, required: true }, // { key, name, icon, site }
});
const { t } = useI18n();
</script>

<template>
  <article
    class="card group relative flex flex-col overflow-hidden border-t-2 border-t-accent/70 p-6 transition duration-200 hover:-translate-y-1 hover:border-accent/60 hover:shadow-lift"
  >
    <span class="absolute end-4 top-4 rounded-full border border-accent/30 bg-accent/10 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-accent-700 rtl:tracking-normal dark:text-accent-300">
      {{ t('catalog.suite_badge') }}
    </span>

    <div class="flex items-center gap-4">
      <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1.5 ring-1 ring-black/5 transition-transform duration-200 group-hover:-translate-y-0.5">
        <img :src="bundle.icon" alt="" loading="lazy" width="36" height="36" class="h-9 w-9" />
      </span>
      <h3 class="text-lg font-bold text-heading" dir="ltr">{{ bundle.name }}</h3>
    </div>

    <p class="mt-3 flex-1 text-sm leading-relaxed text-body">{{ t(`catalog.bundles.${bundle.key}.desc`) }}</p>

    <a
      :href="bundle.site"
      target="_blank"
      rel="noopener"
      class="mt-4 inline-flex items-center gap-1.5 self-start rounded-md text-sm font-semibold text-accent-700 transition hover:text-accent-600 dark:text-accent-400 dark:hover:text-accent-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
      :aria-label="t('catalog.explore_label').replace(':name', bundle.name)"
    >
      {{ t('catalog.bundles_explore') }}
      <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7m0 0H8m9 0v9"/></svg>
    </a>
  </article>
</template>
