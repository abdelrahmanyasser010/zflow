<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { serviceFamilies } from '../../data/navigation';
import { useI18n } from '../../composables/useI18n';
import BrandLogo from '../BrandLogo.vue';
import HeroServiceIcon from './HeroServiceIcon.vue';

const { t, url } = useI18n();
const hover = ref(null);
const focus = ref(null);
const active = computed(() => hover.value ?? focus.value);
const positions = {
  zoho: [-156, -103],
  software: [0, -144],
  ai: [156, -103],
  mobile: [156, 103],
  data: [0, 144],
  it: [-156, 103],
};

// Keep the HTML links and SVG connectors in the same 480 × 384 coordinate space.
const nodes = serviceFamilies.map(({ key, path }, i) => {
  const [x, y] = positions[key];
  return {
    key, path, curve: `M0 0 Q${x} 0 ${x} ${y}`,
    style: { left: (50 + x / 4.8) + '%', top: (50 + y / 3.84) + '%', '--phase': -i * 2 + 's' },
  };
});
</script>

<template>
  <nav class="flow-art" :aria-label="t('families.title')">
    <svg viewBox="-240 -192 480 384" fill="none" aria-hidden="true" class="orbits">
      <g stroke="#80dcff">
        <circle v-for="r in [88, 121, 154, 187]" :key="r" :r="r" stroke-opacity=".11" />
        <path v-for="node in nodes" :key="node.key" :d="node.curve" class="connector"
          :class="{ lit: active === node.key }" stroke-dasharray="3 7" stroke-linecap="round" />
      </g>
      <rect x="-72" y="-72" width="144" height="144" rx="42" fill="#22d3ee" opacity=".12" transform="rotate(16)" />
      <rect x="-64" y="-64" width="128" height="128" rx="36" fill="#122e66" stroke="#60a5fa" stroke-width="2" />
      <BrandLogo icon x="-43" y="-43" width="86" height="86" />
    </svg>
    <Link v-for="node in nodes" :key="node.key" :href="url(node.path)" class="orbit-link"
      :style="node.style" :class="{ lit: active === node.key }" :aria-label="t('families.' + node.key)"
      @pointerenter="$event.pointerType === 'mouse' && (hover = node.key)" @pointerleave="hover = null"
      @focus="hover = null; focus = node.key" @blur="focus = null" @keydown.esc="hover = focus = null">
      <span class="satellite"><HeroServiceIcon :family="node.key" /></span>
      <span class="caption"><bdi>{{ t('hero.nodes.' + node.key) }}</bdi></span>
    </Link>
    <span class="service-name" aria-hidden="true">
      <bdi v-if="active" :key="active">{{ t('families.' + active) }}</bdi>
    </span>
  </nav>
</template>

<style scoped>
.flow-art {
  --node-accent: #62f1ce;
  --node-surface: #123568;
  --node-line: #8bcfff;
  --node-edge: #5497d7;
  position: relative;
  container-type: inline-size;
  width: min(100%, 30rem);
  aspect-ratio: 5 / 4;
  margin: 1.75rem auto;
  background: radial-gradient(ellipse, #2563eb40, transparent 72%);
}
.dark .flow-art {
  --node-surface: #122e66;
  --node-line: #80dcff;
  --node-edge: #508ac9;
}
.orbits { position: absolute; inset: 0; width: 100%; }
.connector { stroke: var(--node-line); stroke-width: 1.6; stroke-opacity: .54; }
.connector.lit { stroke: var(--node-accent); stroke-width: 2.5; stroke-opacity: 1; }
.orbit-link {
  --size: max(42px, 12.9167cqw);
  position: absolute;
  transform: translate(-50%, calc(var(--size) / -2));
  width: 31%;
  display: grid;
  justify-items: center;
  gap: max(5px, 1.6cqw);
  border-radius: .75rem;
  color: #e3f6ff;
  scroll-margin-top: 6rem;
}
.orbit-link:focus-visible { outline: 2px solid var(--node-accent); outline-offset: 3px; }
.satellite {
  width: var(--size);
  aspect-ratio: 1;
  display: grid;
  place-items: center;
  border: 1px solid var(--node-edge);
  border-radius: 29%;
  background: var(--node-surface);
}
.satellite svg { width: 76%; }
.caption {
  font-size: clamp(.75rem, 3.1cqw, .875rem);
  line-height: 1.35;
  text-align: center;
  font-weight: 600;
  text-shadow: 0 0 5px #081632, 0 0 8px #081632;
}
.orbit-link.lit .satellite, .orbit-link:active .satellite {
  border-color: var(--node-accent);
  box-shadow: 0 0 18px #30dfc43d;
}
.orbit-link.lit .caption, .orbit-link:active .caption { color: var(--node-accent); }
.service-name {
  position: absolute;
  top: calc(100% + 1.65rem);
  inset-inline: 0;
  text-align: center;
  font-weight: 600;
  font-size: .9375rem;
  color: var(--node-accent);
  pointer-events: none;
}
@media (max-width: 1023px) {
  .flow-art { width: min(100%, 22rem); margin-block: 0 3.5rem; }
}
@media (prefers-reduced-motion: no-preference) {
  .connector { animation: relay 4s ease-out; transition: stroke 240ms, stroke-opacity 240ms, stroke-width 240ms; }
  .connector.lit { animation: highlight 900ms ease-out; }
  @keyframes relay { from { stroke-dashoffset: 20; } }
  @keyframes highlight { from { stroke-dashoffset: 10; } }
  .satellite {
    animation: drift 12s linear var(--phase) infinite;
    transition: border-color 220ms, box-shadow 220ms;
  }
  .satellite svg { transition: transform 240ms var(--ease-out-soft); }
  .lit .satellite svg { transform: scale(1.06); }
  .service-name bdi { display: inline-block; animation: identify 200ms ease-out; }
  @keyframes identify { from { opacity: 0; transform: translateY(3px); } }
  /* Counter-rotation keeps each glyph upright. */
  @keyframes drift {
    from { transform: rotate(0deg) translateX(1.25cqw) rotate(0deg); }
    to { transform: rotate(360deg) translateX(1.25cqw) rotate(-360deg); }
  }
}
</style>
