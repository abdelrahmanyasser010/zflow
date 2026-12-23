<script setup>
// Horizontal page constraint. `narrow` suits prose-focused pages.
defineProps({
  size: { type: String, default: 'default' }, // 'default' | 'narrow'
});
</script>

<template>
  <div :class="['mx-auto w-full px-4 sm:px-6', size === 'narrow' ? 'max-w-3xl' : 'max-w-6xl']">
    <slot />
  </div>
</template>
