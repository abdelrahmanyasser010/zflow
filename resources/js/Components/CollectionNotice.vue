<script setup>
import { useI18n } from '../composables/useI18n';
defineProps({ purpose: { type: String, required: true } });
const { t, url } = useI18n();
</script>

<template>
  <p class="mt-3 text-xs leading-relaxed" :class="purpose === 'interest' ? 'text-slate-300' : 'text-muted'">
    {{ t('privacy.' + purpose) }}
    <a :href="url('/privacy')" target="_blank" rel="noopener noreferrer" class="font-semibold underline">{{ t('privacy.title') }}</a>
  </p>
</template>
