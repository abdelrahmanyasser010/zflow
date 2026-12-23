<script setup>
import Container from './Container.vue';

// Vertical page rhythm + optional surface. Wraps content in a Container.
defineProps({
  bg: { type: String, default: null }, // null | 'white' | 'tint' | 'brand' | 'gradient'
  size: { type: String, default: 'default' }, // forwarded to Container
  accent: { type: Boolean, default: false }, // add subtle accent top border
});
</script>

<template>
  <section
    :class="[
      'py-9 sm:py-12 lg:py-16 relative',
      bg === 'white' && 'bg-card',
      bg === 'tint' && 'bg-elevated/40',
      bg === 'brand' && 'bg-brand-dark text-white',
      bg === 'gradient' && 'bg-gradient-to-b from-elevated/40 via-card to-card',
      accent && 'before:absolute before:inset-x-0 before:top-0 before:h-px before:bg-gradient-to-r before:from-transparent before:via-accent/40 before:to-transparent',
    ]"
  >
    <Container :size="size"><slot /></Container>
  </section>
</template>
