<script setup>
import Section from '../layout/Section.vue';
import SectionHeading from '../layout/SectionHeading.vue';
import { useI18n } from '../../composables/useI18n';

const { t } = useI18n();
// Operations, software integration, continuity and bilingual delivery.
const symbols = [
  ['M5 6h12v10H5z M31 32h12v10H31z M17 11h14q6 0 6 6v5 M31 37H17q-6 0-6-6v-6', 'M30 17l7 7 7-7 M4 31l7-7 7 7'],
  ['M15 11 3 24l12 13 M33 11l12 13-12 13', 'M28 5 20 43'],
  ['M20 33H15a10 10 0 0 1 0-20h6 M28 13h5a10 10 0 0 1 0 20h-5', 'M16 24l6 6 11-13'],
  ['M6 6h27v17H17l-8 7v-7H6z M18 29v6h13l8 7v-7h4V17h-5', 'M13 14h13 M25 29h10'],
];
</script>

<template>
  <Section id="why" bg="tint">
    <SectionHeading :title="t('why.title')" :subtitle="t('why.subtitle')" />
    <ul class="mt-7 grid gap-6 sm:mt-10 sm:grid-cols-2 sm:gap-9 lg:grid-cols-4">
      <li v-for="(point, i) in t('why.points')" :key="point.title" class="group flex gap-4 sm:block">
        <svg viewBox="0 0 48 48" class="size-10 shrink-0 text-brand-700 dark:text-accent-300 sm:mb-5 sm:size-12"
          fill="none" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true">
          <path :d="symbols[i][0]" />
          <path :d="symbols[i][1]" class="text-teal-600 motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:-translate-y-0.5 dark:text-teal-300" />
        </svg>
        <div>
          <h3 class="text-balance text-lg font-bold leading-snug text-heading sm:text-xl">{{ point.title }}</h3>
          <p class="mt-2 leading-relaxed text-body">{{ point.desc }}</p>
        </div>
      </li>
    </ul>
  </Section>
</template>
