<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';
import { useI18n } from '../../composables/useI18n';

// Compact sun/moon toggle. Source of truth is the `dark` class on <html>
// (applied by the no-flash bootstrap script in app.blade.php); this component
// flips it, persists the choice, and follows OS changes until the user
// makes an explicit selection.
const { t } = useI18n();
const dark = ref(false);
let media = null;
let switchTimer = null;

const apply = (d, persist) => {
  const root = document.documentElement;
  // Brief cross-fade window so colors transition instead of snapping.
  root.classList.add('theme-switching');
  clearTimeout(switchTimer);
  switchTimer = setTimeout(() => root.classList.remove('theme-switching'), 320);
  dark.value = d;
  root.classList.toggle('dark', d);
  if (persist) { try { localStorage.setItem('theme', d ? 'dark' : 'light'); } catch {} }
};

const toggle = () => apply(!dark.value, true);

// Only react to system changes while the user hasn't picked a theme.
const onSystem = (e) => {
  let stored = null;
  try { stored = localStorage.getItem('theme'); } catch {}
  if (!stored) apply(e.matches, false);
};

onMounted(() => {
  dark.value = document.documentElement.classList.contains('dark');
  media = window.matchMedia('(prefers-color-scheme: dark)');
  media.addEventListener('change', onSystem);
});
onBeforeUnmount(() => media?.removeEventListener('change', onSystem));
</script>

<template>
  <button
    type="button"
    :aria-pressed="dark"
    :aria-label="t('nav.theme_toggle')"
    :title="t('nav.theme_toggle')"
    class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white/5 text-slate-300 transition hover:border-accent-400/50 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
    @click="toggle"
  >
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="rotate-90 scale-50 opacity-0"
      enter-to-class="rotate-0 scale-100 opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="rotate-0 scale-100 opacity-100"
      leave-to-class="-rotate-90 scale-50 opacity-0"
    >
      <!-- Sun shown while dark (action: switch to light); moon while light. -->
      <svg v-if="dark" key="sun" class="absolute h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <circle cx="12" cy="12" r="4" />
        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4m11.4-11.4 1.4-1.4" />
      </svg>
      <svg v-else key="moon" class="absolute h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" />
      </svg>
    </Transition>
  </button>
</template>
