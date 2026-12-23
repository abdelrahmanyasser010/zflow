<script setup>
import CompactGroup from './layout/CompactGroup.vue';
import { computed } from 'vue';
import { useI18n } from '../composables/useI18n';
import { serviceKeys } from '../data/services';
const props = defineProps({ limit: Number, detailed: Boolean });
const { t } = useI18n();
const shown = computed(() => serviceKeys.slice(0, props.limit ?? serviceKeys.length));
</script>
<template>
  <div class="grid gap-3 sm:gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <article v-for="(k, i) in shown" :id="'service-' + k" :key="k" v-reveal="(i % 3) * 90" class="card scroll-mt-24 hover:-translate-y-1 hover:border-accent/50 hover:shadow-lift">
      <h3 class="text-lg font-bold text-heading">{{ t(`services.items.${k}.title`) }}</h3>
      <p class="mt-2 leading-relaxed text-body">{{ t(`services.items.${k}.desc`) }}</p>
      <CompactGroup v-if="detailed" heading="div" :title="t('hero.details')" class="mt-2 text-sm font-semibold text-brand-700 dark:text-accent-300 sm:hidden">
        <ul class="sm:mt-4 list-disc space-y-1 ps-5 text-sm text-body">
          <li v-for="(p, i) in t(`services.items.${k}.points`)" :key="i">{{ p }}</li>
        </ul>
      </CompactGroup>
    </article>
  </div>
</template>
