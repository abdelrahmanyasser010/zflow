<script setup>
import { computed, ref, useId, watch } from 'vue';
import { productCategories } from '../../data/products';
import { useI18n } from '../../composables/useI18n';

const props = defineProps({ expertise: Boolean, family: { type: String, required: true } });
const { t, locale } = useI18n();
const id = useId();
const current = ref(0);
const steps = computed(() => t('workflow.' + props.family));
watch(() => props.family, () => { current.value = 0; });

// The text lives in the language catalog. The scene uses the same stage order in both languages.
const scenes = {
  ai: ['message', 'files', 'agent', 'review', 'database'],
  zoho: ['people', 'box', 'branch', 'bill', 'review'],
  mobile: ['phone', 'date', 'pin', 'review', 'database'],
  data: ['files', 'branch', 'review', 'database', 'chart'],
  software: ['web', 'api', 'branch', 'database', 'message'],
  it: ['chart', 'people', 'server', 'cloud', 'review'],
};
const products = productCategories.flatMap(category => category.products);
const zohoIcons = ['crm', 'inventory', 'creator', 'books'].map(key => products.find(product => product.key === key).icon);
const symbols = {
  api: 'M-20-19h-6v38h6M20-19h6v38h-6M-16 7l4-14 4 14m-6-6h5M-3 7V-7h5a4 4 0 0 1 0 8h-5M12-7h6m-3 0V7m-3 0h6',
  cloud: 'M-12 11a9 9 0 0 1-1-18 14 14 0 0 1 26 1 9 9 0 0 1-1 17ZM-12 19h24M0 11v8',
  server: 'M-19-18h38v14h-38zM-19 4h38v14h-38zM-12-11h1M-12 11h1M2-11h10M2 11h10',
  message: 'M-20-15H20V11H-6L-15 20V11H-20Z M-11-6H11 M-11 2H4',
  files: 'M-12-19H15V14H-12Z M-19-12V21H8 M-5-10H8 M-5-3H8 M-5 4H3',
  agent: 'M0-22 6-6 22 0 6 6 0 22-6 6-22 0-6-6Z M13-16H21 M17-20V-12',
  review: 'M-17 0-5 12 18-13 M-17-10V-19H-6 M7 19H18V8',
  database: 'M-17-12A17 7 0 1 0 17-12A17 7 0 1 0-17-12V12A17 7 0 0 0 17 12V-12 M-17 0A17 7 0 0 0 17 0',
  people: 'M-17-9A8 8 0 1 0-1-9A8 8 0 1 0-17-9 M-22 16Q-9-7 4 16 M7-16Q20-9 7-2 M9 5Q16 5 21 16',
  box: 'M0-21 19-10V11L0 22-19 11V-10Z M-19-10 0 1 19-10 M0 1V22 M-10-15 9-4V4',
  branch: 'M-18 0H-9C4 0-9-14 6-14H20 M-9 0C4 0-9 14 6 14H20 M14-20 20-14 14-8 M14 8 20 14 14 20',
  bill: 'M-14-20H14V20L7 15 0 20-7 15-14 20Z M-7-11H7 M-7-3H7 M2 6H7',
  phone: 'M-12-21H12Q15-21 15-18V18Q15 21 12 21H-12Q-15 21-15 18V-18Q-15-21-12-21 M-5-16H5 M-3 15H3',
  date: 'M-18-14H18V18H-18Z M-18-5H18 M-9-20V-9 M9-20V-9 M-7 6-2 11 8 1',
  pin: 'M0 22Q-16 3-16-5A16 16 0 1 1 16-5Q16 3 0 22Z M-5-5A5 5 0 1 0 5-5A5 5 0 1 0-5-5',
  chart: 'M-18 18V4 M-6 18V-4 M6 18V2 M18 18V-14 M-18-6-6-14 6-8 18-21',
  web: 'M-21-16H21V16H-21Z M-21-6H21 M-14-11H-12 M-6-11H-4 M-13 2H5 M-13 9H-3',
  code: 'M-10-12-22 0-10 12 M10-12 22 0 10 12 M5-20-5 20',
};
const x = i => 60 + (locale.value === 'ar' ? 4 - i : i) * 120;
// Each example follows its own route through the five stations.
const routes = {
  ai: [110, 74, 110, 146, 110],
  mobile: [146, 110, 74, 110, 146],
  software: [90, 90, 145, 145, 90],
  zoho: [115, 145, 115, 75, 115],
  data: [146, 128, 110, 92, 74],
  it: [78, 138, 78, 138, 78],
};
const y = i => routes[props.family][i];
const path = i => `M${x(i)} ${y(i)} C${x(i)} ${y(i) - 96} ${x(i + 1)} ${y(i + 1) + 96} ${x(i + 1)} ${y(i + 1)}`;
</script>

<template>
  <figure class="journey" :class="{ expertise }" :aria-label="t('families.' + family)">
    <figcaption class="flex items-center justify-between gap-2 text-sm text-teal-200">
      <span>{{ t('workflow.label') }} · {{ t('families.' + family) }}</span>
      <bdi dir="ltr" class="shrink-0 tabular-nums">0{{ current + 1 }} / 05</bdi>
    </figcaption>
    <div v-if="expertise" class="grid mt-2 text-pretty font-medium leading-relaxed" aria-live="polite">
      <p v-for="key in Object.keys(scenes)" :key="key" class="col-start-1 row-start-1" :class="{ invisible: key !== family }">{{ t('discovery.' + key + '.value') }}</p>
    </div>
    <div :key="family" v-reveal class="scene">
      <svg viewBox="0 0 600 220" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <g v-for="i in 4" :key="i">
          <path v-for="offset in [-8, 0, 8]" class="trace" pathLength="1" :style="{ '--index': i }" :key="offset" :d="path(i - 1)" :transform="'translate(0 '+offset+')'"
            :stroke="i <= current ? '#56f2cf' : '#40669f'" stroke-width="2" />
          <path v-if="i === current" class="transfer" :d="path(i - 1)" stroke="white" stroke-width="5" pathLength="1" />
        </g>
        <g v-for="(symbol, i) in scenes[family]" :key="symbol" :transform="'translate('+x(i)+' '+y(i)+')'">
          <g class="station" :class="{ active: i === current }" :style="{ '--order': i }">
            <path d="M-46 0 0-23 46 0V13L0 36-46 13Z" fill="#12448f" stroke="#488ff1"/>
            <path d="M-46 0 0 23 46 0 0-23Z" :fill="i === current ? '#36e6bd' : '#1e62c4'"/>
            <g v-if="family === 'zoho' && zohoIcons[i]">
              <rect x="-25" y="-50" width="50" height="50" rx="10" fill="white" />
              <image :href="zohoIcons[i]" x="-20" y="-45" width="40" height="40" />
            </g>
            <path v-else :d="symbols[symbol]" transform="translate(0 -25)" stroke-width="3.5" :stroke="i === current ? '#71ffdf' : '#e0efff'"/>
          </g>
        </g>
      </svg>
      <button v-for="([title], i) in steps" :key="title" type="button" class="station-button"
        :style="{ left: x(i)/6+'%' }" :aria-pressed="current === i" :aria-controls="id" @click="current = i">
        <span aria-hidden="true">0{{ i + 1 }}</span><span class="sr-only">{{ title }}</span>
      </button>
    </div>
    <div class="mt-3 flex min-h-32 items-center gap-1 border-t border-white/20 pt-3">
      <button type="button" class="journey-arrow" :aria-label="t('workflow.previous')" :disabled="!current" @click="current--">
        <span aria-hidden="true" class="rtl:rotate-180">←</span>
      </button>
      <div :id="id" aria-live="polite" aria-atomic="true" class="min-w-0 grow text-center [overflow-wrap:anywhere]">
        <strong class="text-lg"><bdi>{{ steps[current][0] }}</bdi></strong>
        <p class="mx-auto mt-1 max-w-md text-sm leading-relaxed text-slate-200">{{ steps[current][1] }}</p>
      </div>
      <button type="button" class="journey-arrow" :aria-label="t('workflow.next')" :disabled="current === steps.length - 1" @click="current++">
        <span aria-hidden="true" class="rtl:rotate-180">→</span>
      </button>
    </div>
  </figure>
</template>

<style scoped>
.expertise figcaption { min-height: 2.5rem; }
.expertise .scene { max-width: 32rem; }
.expertise .scene + div { min-height: 7.75rem; }
@media (max-width: 639px) {
  .expertise .scene + div { min-height: 9.5rem; }
}
.journey { color:white; background:rgb(var(--c-ink)); padding:clamp(12px,3vw,32px); border-radius:12px; }
.scene { position:relative; margin:auto; max-width:660px; padding-bottom:36px; }
.scene svg { width:100%; overflow:visible; }
.station-button { position:absolute; bottom:0; height:100%; display:flex; justify-content:center; align-items:end; padding-bottom:10px; transform:translateX(-50%); width:20%; min-height:44px; font-size:.875rem; font-variant-numeric:tabular-nums; }
.station-button[aria-pressed=true] { color:#5ff5ce; text-decoration:underline; text-underline-offset:6px; }
.journey-arrow { flex:none; display:grid; place-items:center; width:44px; height:44px; color:#5ff5ce; font-size:1.5rem; }
.journey-arrow:disabled { opacity:.35; }
.station.active { transform:translateY(-10px); }
@media (prefers-reduced-motion:no-preference) {
  .expertise p.col-start-1:not(.invisible) { animation: settle var(--dur-normal) var(--ease-out-soft); }
  .expertise .entered .trace { stroke-dasharray: 1; animation: route-in 520ms var(--ease-out-soft) calc(var(--index) * 90ms) backwards; }
  @keyframes route-in { from { stroke-dashoffset: 1; } }
  .station-button:hover { color:#5ff5ce; }
  .station { transition:transform var(--dur-normal) var(--ease-out-soft); }
  .entered .station { animation:arrive .55s var(--ease-out-soft) calc(var(--order)*80ms) backwards; }
  .transfer { stroke-dasharray:.16 .84; animation:send .7s ease-in-out forwards; }
  @keyframes arrive { from { transform:translateY(18px); opacity:.2; } }
  @keyframes send { from { stroke-dashoffset:1; } to { stroke-dashoffset:0; opacity:0; } }
}
@media (prefers-reduced-motion:reduce) { .transfer { display:none; } }
</style>
