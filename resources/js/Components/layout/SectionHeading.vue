<script setup>
// Consistent section header: optional eyebrow, title (any level), optional subtitle.
// rtl:tracking-normal — letter-spacing breaks Arabic glyph joining.
defineProps({
  as: { type: String, default: 'h2' },
  eyebrow: { type: String, default: '' },
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  center: Boolean,
});
</script>

<template>
  <div :class="center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl'">
    <p v-if="eyebrow" class="text-sm font-bold uppercase tracking-wider text-accent-700 rtl:tracking-normal dark:text-accent-400">
      {{ eyebrow }}
    </p>
    <component
      :is="as"
      :class="[as === 'h1' ? 'text-3xl' : 'text-[clamp(1.5rem,6.7vw,1.75rem)]', 'leading-tight rtl:leading-snug font-bold tracking-tight text-heading sm:text-4xl rtl:tracking-normal', eyebrow && 'mt-2']"
    >
      {{ title }}
    </component>
    <p v-if="subtitle" class="mt-2 sm:mt-3 sm:text-lg leading-relaxed text-body">{{ subtitle }}</p>
  </div>
</template>
