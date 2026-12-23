<script setup>
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import { Link } from '@inertiajs/vue3';
import Container from './Container.vue';
import { useI18n } from '../../composables/useI18n';

// Desktop nav item with a flyout panel.
// Pointer-driven (opens on hover, no dead gap: the panel is a DOM child of the
// trigger's <li>) plus full keyboard support (opens on focus, Escape closes
// and returns focus, menu closes when focus leaves the item).
const props = defineProps({
  label: { type: String, required: true },
  to: { type: String, required: true },
  active: { type: Boolean, default: false },
  // 'compact' anchors the panel directly under the trigger;
  // 'mega' spans the navbar container width (panel is positioned
  // relative to the sticky header).
  mode: { type: String, default: 'compact' }, // 'compact' | 'mega'
  // `themed` renders the panel on the page's semantic surface tokens
  // (card/line) so menu content adapts to light & dark mode. Default keeps
  // the fixed dark-navy chrome used by the About and Products menus.
  themed: { type: Boolean, default: false },
});

const { url } = useI18n();
const open = ref(false);
const surfaceClass = computed(() => props.themed
  ? 'bg-card border-line shadow-lift'
  : 'bg-brand-dark border-white/10 shadow-xl shadow-brand-950/60');
const root = ref(null);
let closeTimer = null;

const show = () => { clearTimeout(closeTimer); open.value = true; };
// Short grace period so crossing decorative pixels never flickers the menu.
const hideSoon = () => { clearTimeout(closeTimer); closeTimer = setTimeout(() => { open.value = false; }, 160); };
const onFocusOut = (e) => { if (!root.value?.contains(e.relatedTarget)) open.value = false; };
const onKeydown = (e) => {
  if (e.key === 'Escape' && open.value) {
    root.value?.querySelector('.nav-trigger')?.focus();
    open.value = false;
    e.stopPropagation();
  }
};
const onDocKeydown = (e) => {
  if (!root.value?.contains(e.target) && e.key === 'Escape' && open.value) open.value = false;
};
// Document-level Escape support while a panel is open (pointer users have no
// focus inside the menu).
watch(open, (v) => {
  document[v ? 'addEventListener' : 'removeEventListener']('keydown', onDocKeydown, true);
});
onBeforeUnmount(() => {
  clearTimeout(closeTimer);
  document.removeEventListener('keydown', onDocKeydown, true);
});
</script>

<template>
  <li
    ref="root"
    :class="[mode === 'compact' ? 'relative' : 'static', 'flex']"
    @pointerenter="show"
    @pointerleave="hideSoon"
    @focusin="show"
    @focusout="onFocusOut"
    @keydown="onKeydown"
  >
    <Link
      :href="url(to)"
      class="nav-trigger group relative flex h-full items-center gap-1 px-2 text-sm font-semibold transition-colors hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-400"
      :class="active || open ? 'text-white' : 'text-slate-300'"
      aria-haspopup="true"
      :aria-expanded="open"
    >
      {{ label }}
      <svg class="h-3.5 w-3.5 shrink-0 opacity-60 transition-transform duration-150" :class="open && 'rotate-180'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/></svg>
      <span
        class="absolute inset-x-3 bottom-0 h-0.5 origin-center rounded-full bg-accent-400 transition-transform duration-200 ease-out"
        :class="active || open ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
        aria-hidden="true"
      ></span>
    </Link>
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="translate-y-1 opacity-0"
      enter-to-class="translate-y-0 opacity-100"
      leave-active-class="transition duration-100 ease-in"
      leave-from-class="translate-y-0 opacity-100"
      leave-to-class="translate-y-1 opacity-0"
    >
      <!-- Panels attach flush to the bottom edge of the floating bar and share
           its translucent dark surface, continuing it as one rounded shape. -->
      <div
        v-if="open"
        class="max-h-[calc(100dvh-6rem)] overflow-y-auto border-x border-b"
        :class="[surfaceClass, mode === 'mega'
          ? 'absolute inset-x-0 top-full z-50 rounded-b-2xl'
          : 'absolute start-0 top-full z-50 rounded-b-xl py-1.5']"
      >
        <Container v-if="mode === 'mega'">
          <slot />
        </Container>
        <slot v-else />
      </div>
    </Transition>
  </li>
</template>
