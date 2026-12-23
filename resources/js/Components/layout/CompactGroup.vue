<script setup>
import { ref, useId } from 'vue';

defineOptions({ inheritAttrs: false });
defineProps({ title: { type: String, required: true }, heading: { type: String, default: 'h2' } });
const expanded = ref(false);
const panel = useId();
</script>

<template>
  <component :is="heading" v-bind="$attrs">
    <span class="hidden sm:inline">{{ title }}</span>
    <button type="button" class="flex min-h-11 w-full items-center justify-between gap-3 text-start sm:hidden"
      :aria-expanded="expanded" :aria-controls="panel" @click="expanded = !expanded">
      {{ title }}
      <span aria-hidden="true" class="text-xl">{{ expanded ? '−' : '+' }}</span>
    </button>
  </component>
  <div :id="panel" class="disclosure-body" :class="{ 'hidden sm:block': !expanded }"><slot /></div>
</template>
