<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';

const { t, locale, page } = useI18n();
const other = computed(() => (locale.value === 'en' ? 'ar' : 'en'));
const language = computed(() => other.value === 'ar' ? 'العربية' : 'English');
const switchHref = computed(() => page.url.replace(/^\/(en|ar)/, `/${other.value}`));
</script>

<template>
  <!-- Language names are intentionally written in their own language (i18n convention) -->
  <Link
    :href="switchHref"
    :hreflang="other"
    :aria-label="t('nav.switch_label') + ' · ' + other.toUpperCase() + ' · ' + language"
    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-full border border-white/15 bg-white/5 px-1.5 sm:px-3 py-1.5 text-sm font-semibold text-slate-300 transition hover:border-accent-400/50 hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
  >
    <span class="uppercase sm:hidden">{{ other }}</span>
    <span class="hidden sm:inline">{{ language }}</span>
  </Link>
</template>
