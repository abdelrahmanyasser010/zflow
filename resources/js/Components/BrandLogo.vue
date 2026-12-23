<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../composables/useI18n';

defineProps({
  icon: Boolean,
  variant: { type: String, default: 'light', validator: value => ['light', 'dark'].includes(value) },
});

const { url } = useI18n();
</script>

<template>
  <svg v-if="icon" viewBox="0 0 86 86" aria-hidden="true">
    <image :href="'/images/brand/zflow-icon.webp'" width="86" height="86" />
  </svg>
  <Link v-else :href="url()" dir="ltr" class="block rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">
    <img :src="`/images/brand/zflow-${variant}.webp`" alt="ZFlow Solutions" width="960" height="168" class="h-auto w-full">
  </Link>
</template>
