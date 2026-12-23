<script setup>
import { ref, useId } from 'vue';
import ServiceJourney from './ServiceJourney.vue';
import { Link } from '@inertiajs/vue3';
import { serviceFamilies } from '../../data/navigation';
import { useI18n } from '../../composables/useI18n';
import FamilyIcon from './FamilyIcon.vue';
import { serviceKeys, softwareKeys } from '../../data/services';
defineProps({ home: Boolean });
// Retain incoming links to the former homepage catalog.
const legacy = {
  zoho: ['zoho-erp', ...serviceKeys.slice(0, 6).map(key => 'service-' + key)],
  software: softwareKeys.map(key => 'sw-' + key),
  it: ['it-services'],
};
const selected = ref('ai');
const panel = useId();
const { t, url } = useI18n();
</script>

<template>
  <div :class="{ expertise: home }" class="grid items-start gap-4 lg:grid-cols-[2fr_3fr] lg:gap-12">
    <div>
      <p :class="{ 'max-lg:sr-only': home }" class="mb-3 text-sm text-body">{{ t('workflow.select') }}</p>
      <ul class="grid sm:grid-cols-2 lg:grid-cols-1" :class="home ? 'grid-cols-2 gap-2' : 'gap-x-6'">
        <li v-for="item in serviceFamilies" :id="home ? item.key : undefined" :key="item.key"
          class="flex items-center scroll-mt-24 border-t border-line" :class="{ 'border-brand-700 dark:border-teal-300': selected === item.key }">
          <template v-if="home">
            <span v-for="anchor in legacy[item.key]" :id="anchor" :key="anchor" class="block scroll-mt-24" />
          </template>
          <button type="button" @pointerenter="home && $event.pointerType === 'mouse' && (selected = item.key)"
            @focus="home && (selected = item.key)"
            class="service-entry flex min-h-12 flex-1 items-center gap-3 py-3 text-start text-base font-semibold"
            :class="selected === item.key ? 'text-brand-700 dark:text-teal-300' : 'text-heading'"
            :aria-pressed="selected === item.key" :aria-controls="panel" @click="selected = item.key">
            <FamilyIcon :family="item.key" class="h-6 w-6 shrink-0" />
            <span class="grow" :class="{ 'max-lg:sr-only': home }">{{ t('families.' + item.key) }}</span>
            <span v-if="home" aria-hidden="true" class="grow lg:hidden">{{ t('discovery.' + item.key + '.short') }}</span>
            <span aria-hidden="true" class="h-2 w-2 shrink-0 rounded-full bg-current" :class="{ invisible: selected !== item.key }" />
          </button>
          <Link :href="url(item.path)" :aria-label="t('families.explore') + ' · ' + t('families.' + item.key)"
            :class="{ 'max-lg:hidden': home }" class="ms-2 grid h-11 w-11 shrink-0 place-items-center text-lg text-brand-700 dark:text-teal-300">
            <span aria-hidden="true" class="rtl:-scale-x-100">↗</span>
          </Link>
        </li>
      </ul>
    </div>
    <div :id="panel" class="min-w-0">
      <ServiceJourney :family="selected" :expertise="home" />
      <Link :href="url(serviceFamilies.find(item => item.key === selected).path)"
        class="mt-2 inline-flex min-h-11 items-center gap-2 font-semibold text-brand-700 hover:underline dark:text-accent-300">
        {{ home ? t('discovery.explore') : t('families.' + selected) }} <span aria-hidden="true" class="rtl:-scale-x-100">↗</span>
      </Link>
    </div>
  </div>
</template>

<style scoped>
.expertise li { border: 0; }
.expertise .service-entry { padding: .8rem; border-radius: .75rem; transition: color 180ms, background-color 180ms; }
.expertise .service-entry[aria-pressed=true] { background: rgb(var(--c-selected)); color: rgb(var(--c-link)); }
@media (max-width: 1023px) {
  .expertise .service-entry { font-size: .875rem; padding: .5rem; gap: .5rem; }
}
@media (prefers-reduced-motion: no-preference) {
  .expertise .mark { transition: transform var(--dur-normal) var(--ease-out-soft); }
  .expertise [aria-pressed=true] .mark { transform: scale(1.15); }
}
</style>
