<script setup>
import { useI18n } from '../composables/useI18n';
const { t, waLink } = useI18n();
const whatsappUrl = waLink();
</script>
<template>
  <a v-if="whatsappUrl" :href="whatsappUrl" target="_blank" rel="noopener" :aria-label="t('whatsapp.label')"
     class="fixed bottom-[calc(1rem+env(safe-area-inset-bottom))] end-4 z-40 flex min-h-11 items-center gap-2 rounded-full bg-[#25D366] px-4 py-3 font-semibold text-white shadow-lg transition-transform duration-200 hover:-translate-y-1 hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#25D366] sm:bottom-5 sm:end-5">
    <svg class="h-6 w-6" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true"><path d="M380.9 97.1C339 55.1 283.2 32 223.9 32 101.5 32 1.9 131.5 1.9 254c0 39.1 10.2 77.3 29.6 111L0 480l118.4-31.1c32.6 17.8 69.4 27.2 105.4 27.2h.1c122.4 0 222-99.5 222-222 0-59.3-23.1-115.1-65-157zm-157 341.3c-32.9 0-65.1-8.8-93.2-25.5l-6.7-4-70.3 18.4 18.8-68.5-4.4-7C49.6 322.5 40 288.8 40 254 40 152.5 122.5 70 224 70c49.2 0 95.5 19.2 130.3 54.1 34.8 34.9 54 81.2 54 130.4-.1 101.5-82.6 183.9-184.4 183.9zm101.1-137.8c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.5-14.3 18-17.5 21.7-3.2 3.7-6.5 4.2-12 1.4-32.7-16.3-54.2-29.2-75.8-66.2-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2s-9.7 1.4-14.8 6.9c-5.1 5.5-19.4 19-19.4 46.3s19.9 53.7 22.6 57.4c2.8 3.7 39.1 59.7 94.7 83.7 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.6-5-4-10.1-6.8z"/></svg>
    <span class="hidden sm:inline">{{ t('whatsapp.label') }}</span>
  </a>
</template>
