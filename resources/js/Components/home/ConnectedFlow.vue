<script setup>
import { useI18n } from '../../composables/useI18n';
import FamilyIcon from '../services/FamilyIcon.vue';

const { t } = useI18n();
const path = ['mobile', 'zoho', 'ai', 'software', 'data'];
</script>

<template>
  <figure class="mb-6 sm:mb-10">
    <figcaption class="mb-5 text-body">{{ t('discovery.example') }}</figcaption>
    <ol v-reveal class="grid sm:grid-cols-5">
      <li v-for="(key, i) in path" :key="key" :style="{ '--index': i }"
        class="relative flex items-center gap-3 py-1 sm:py-0 text-sm font-semibold text-heading sm:flex-col sm:gap-2 sm:text-center sm:text-base">
        <span class="relative z-10 grid size-9 shrink-0 place-items-center rounded-full bg-brand-50 text-link sm:size-16 dark:bg-elevated">
          <FamilyIcon :family="key" class="size-6 sm:size-8" />
        </span>
        <span class="sm:px-2">{{ t('discovery.' + key + '.step') }}</span>
        <span v-if="i < path.length - 1" aria-hidden="true" class="wire absolute start-[17px] top-1/2 h-1/2 w-0.5 bg-line sm:start-1/2 sm:top-8 sm:h-0.5 sm:w-1/2" />
        <span v-if="i > 0" aria-hidden="true" class="wire absolute start-[17px] top-0 h-1/2 w-0.5 bg-line sm:start-0 sm:top-8 sm:h-0.5 sm:w-1/2" />
      </li>
    </ol>
    <div class="mt-4 flex items-center justify-center gap-3 rounded-lg bg-brand-dark px-4 py-3 font-semibold text-white sm:mt-6">
      <FamilyIcon family="it" class="size-6 shrink-0 text-teal-300" />{{ t('discovery.it.step') }}
    </div>
  </figure>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
  .entered .wire::before {
    content: ''; display: block; height: 100%; background: rgb(var(--c-accent)); transform-origin: top;
    animation: connect 480ms var(--ease-out-soft) calc(var(--index) * 220ms) backwards;
  }
  @keyframes connect { from { transform: scale(0); } }
  @media (min-width: 640px) {
    .entered .wire::before { transform-origin: left; }
    :global([dir=rtl]) .entered .wire::before { transform-origin: right; }
  }
}
</style>
