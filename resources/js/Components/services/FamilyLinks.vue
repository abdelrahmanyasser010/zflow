<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import { serviceFamilies } from '../../data/navigation';
import FamilyIcon from './FamilyIcon.vue';
const { t, url } = useI18n();
defineEmits(['navigate']);
</script>
<template>
  <ul class="grid gap-2 min-[360px]:grid-cols-2 lg:grid-cols-3">
    <li v-for="item in serviceFamilies" :key="item.key">
      <Link :href="url(item.path)" class="flex h-full items-center gap-2 rounded-lg border border-current/20 p-2 sm:p-3 text-sm font-bold hover:underline focus-visible:outline focus-visible:outline-2 focus-visible:outline-accent-500" @click="$emit('navigate')">
        <FamilyIcon :family="item.key" class="h-5 w-5 shrink-0"/>{{ t('families.' + item.key) }}
      </Link>
    </li>
  </ul>
</template>
