<script setup>
import { useI18n } from '../../composables/useI18n';

// One selectable consultation-type card. The parent owns selection state.
defineProps({
  service: { type: Object, required: true },   // { key, duration }
  selected: { type: Boolean, default: false },
});
const emit = defineEmits(['select']);
const { t } = useI18n();
</script>

<template>
  <button
    type="button"
    class="group flex w-full items-center gap-3.5 rounded-xl border p-4 text-start transition duration-200 hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
    :class="selected
      ? 'border-accent bg-accent/10 ring-1 ring-accent'
      : 'border-line bg-card hover:border-accent/60 hover:bg-elevated'"
    :aria-pressed="selected"
    @click="emit('select', service.key)"
  >
    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-accent/10 text-accent-700 dark:text-accent-300" aria-hidden="true">
      <svg v-if="service.key === 'zoho_erp'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 5h16v5H4zM4 14h7v5H4zM15 14h5v5h-5z" stroke-linejoin="round"/></svg>
      <svg v-else-if="service.key === 'ai_automation'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1m0-12.8-2.1 2.1m-8.6 8.6-2.1 2.1"/><circle cx="12" cy="12" r="4"/></svg>
      <svg v-else-if="service.key === 'mobile_app'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="6" y="2.5" width="12" height="19" rx="2"/><path d="M10 18.5h4"/></svg>
      <svg v-else-if="service.key === 'custom_software'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="m9 9-3 3 3 3m6-6 3 3-3 3m-2-7-2 8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      <svg v-else-if="service.key === 'website_ecommerce'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18M7 6h.01M10 6h.01"/></svg>
      <svg v-else-if="service.key === 'it_services'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="3" width="16" height="7" rx="1.5"/><rect x="4" y="14" width="16" height="7" rx="1.5"/><path d="M7 6.5h.01M7 17.5h.01"/></svg>
      <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18M3 12h18"/><circle cx="12" cy="12" r="9"/></svg>
    </span>
    <span
      class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border transition"
      :class="selected ? 'border-accent bg-accent text-brand-dark' : 'border-line text-transparent group-hover:border-accent/50'"
      aria-hidden="true"
    >
      <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
    </span>
    <span class="min-w-0 flex-1">
      <span class="block font-semibold text-heading">{{ t(`booking.services.${service.key}.title`) }}</span>
      <span class="mt-0.5 block text-sm leading-snug text-muted">{{ t(`booking.services.${service.key}.desc`) }}</span>
    </span>
    <span
      v-if="service.duration"
      class="shrink-0 rounded-full border px-2.5 py-1 text-xs font-semibold"
      :class="selected ? 'border-accent/40 bg-accent/15 text-accent-700 dark:text-accent-300' : 'border-line text-muted'"
    >
      {{ t('booking.duration').replace(':minutes', service.duration) }}
    </span>
  </button>
</template>
