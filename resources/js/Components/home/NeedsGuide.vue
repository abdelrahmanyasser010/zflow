<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { serviceFamilies } from '../../data/navigation';
import { useI18n } from '../../composables/useI18n';
import FamilyIcon from '../services/FamilyIcon.vue';
import Section from '../layout/Section.vue';
import { openBooking } from '../../booking';

const { t, url } = useI18n();
const needs = ['ai', 'zoho', 'software', 'mobile', 'data', 'it'];
const selected = ref(needs[0]);
const service = computed(() => serviceFamilies.find(item => item.key === selected.value));
</script>

<template>
  <Section id="needs" bg="tint" class="scroll-mt-20 max-sm:py-6">
    <div class="grid items-center gap-6 lg:grid-cols-2 lg:gap-16">
      <div>
        <h2 class="text-balance text-2xl font-bold text-heading sm:text-4xl">{{ t('discovery.help') }}</h2>
        <label for="business-need" class="mt-3 block text-body">{{ t('discovery.choose') }}</label>
        <select id="business-need" v-model="selected" class="field mt-4 bg-card" aria-controls="recommendation">
          <option v-for="key in needs" :key="key" :value="key">{{ t('discovery.' + key + '.need') }}</option>
        </select>
      </div>
      <div class="min-w-0">
        <div id="recommendation" class="grid" aria-live="polite" aria-atomic="true">
          <div v-for="key in needs" :key="key" class="answer col-start-1 row-start-1" :class="{ invisible: selected !== key }">
            <h3 class="flex items-center gap-3 text-lg font-bold text-heading sm:text-xl">
              <FamilyIcon :family="key" class="size-8 shrink-0 text-link" />{{ t('families.' + key) }}
            </h3>
            <p class="mt-2 leading-relaxed text-body">{{ t('discovery.' + key + '.approach') }}</p>
          </div>
        </div>
        <div class="mt-3 flex flex-wrap items-center gap-x-5">
          <Link :href="url(service.path)" class="inline-flex min-h-11 items-center gap-2 font-bold text-link hover:underline">
            {{ t('discovery.explore') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
          </Link>
          <button type="button" class="min-h-11 font-semibold text-heading underline underline-offset-4" @click="openBooking">{{ t('hero.cta_book') }}</button>
        </div>
      </div>
    </div>
  </Section>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
  .answer:not(.invisible) { animation: settle var(--dur-normal) var(--ease-out-soft); }
}
</style>
