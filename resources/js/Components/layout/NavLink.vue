<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';

// Plain desktop nav item sharing the trigger styling of NavDropdown.
defineProps({
  to: { type: String, default: '' },
  active: { type: Boolean, default: false },
});
const { url } = useI18n();
</script>

<template>
  <li class="flex">
    <Link
      :href="url(to)"
      :aria-current="active ? 'page' : undefined"
      class="group relative flex h-full items-center px-2 text-sm font-semibold transition-colors hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-400"
      :class="active ? 'text-white' : 'text-slate-300'"
    >
      <slot />
      <span
        class="absolute inset-x-3 bottom-0 h-0.5 origin-center rounded-full bg-accent-400 transition-transform duration-200 ease-out"
        :class="active ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100'"
        aria-hidden="true"
      ></span>
    </Link>
  </li>
</template>
