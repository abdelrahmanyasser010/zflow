<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';

// One Zoho application in the directory: official icon, name, business
// purpose, category and an "Explore Product" action. Published detail pages
// link internally; the rest lead to the app's official page until ZFlow
// publishes its own.
const props = defineProps({
  app: { type: Object, required: true },   // { key, name, icon, category, cats, site }
  categoryLabel: { type: String, required: true },
});
const { t, url, page } = useI18n();
const hasDetailPage = computed(() => (page.props.productPages ?? []).includes(props.app.key));
const actionClass = 'mt-2 inline-flex min-h-11 items-center gap-1.5 self-start rounded-md text-sm font-semibold text-accent-700 transition hover:text-accent-600 dark:text-accent-400 dark:hover:text-accent-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400';
</script>

<template>
  <article
    class="card group flex flex-col p-3 sm:p-5 transition duration-200 hover:-translate-y-1 hover:border-accent/50 hover:shadow-lift"
  >
    <div class="flex flex-col items-start gap-2 sm:flex-row sm:gap-3.5">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1.5 ring-1 ring-black/5 transition-transform duration-200 group-hover:-translate-y-0.5">
        <img :src="app.icon" alt="" loading="lazy" width="32" height="32" class="h-8 w-8" />
      </span>
      <div class="min-w-0 max-w-full">
        <h3 class="font-bold text-heading" dir="ltr">{{ app.name }}</h3>
        <p class="mt-0.5 text-xs font-medium text-muted">{{ categoryLabel }}</p>
      </div>
    </div>

    <p class="mt-3 flex-1 text-sm leading-relaxed text-body">{{ t(`catalog.apps.${app.key}.desc`) }}</p>

    <Link v-if="hasDetailPage" :href="url('/zoho/' + app.key)" :class="actionClass">
      {{ t('catalog.explore') }}
      <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
    </Link>
    <a v-else :href="app.site" target="_blank" rel="noopener" :class="actionClass" :aria-label="t('catalog.explore_label').replace(':name', app.name)">
      {{ t('catalog.explore') }}
      <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5 rtl:-scale-x-100 rtl:group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7m0 0H8m9 0v9"/></svg>
    </a>
  </article>
</template>
