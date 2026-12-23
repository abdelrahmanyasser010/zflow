<script setup>
import { Link } from '@inertiajs/vue3';
import { openBooking } from '../../booking';
import { serviceFamilies } from '../../data/navigation';
import { useI18n } from '../../composables/useI18n';
import FamilyIcon from './FamilyIcon.vue';
const { t, url } = useI18n();
const featured = serviceFamilies.filter(item => ['ai', 'mobile'].includes(item.key));
</script>
<template>
  <div class="grid overflow-hidden rounded-xl md:grid-cols-2">
    <section v-for="item in featured" :key="item.key" :id="item.key" v-reveal class="spotlight flex scroll-mt-24 flex-col bg-[#081632] even:bg-[#103774] p-5 text-white sm:p-9">
      <p class="flex items-center gap-3 font-bold text-accent-300"><FamilyIcon :family="item.key" class="h-8 w-8 shrink-0"/>{{ t('families.' + item.key) }}</p>
      <h2 class="mt-3 text-xl sm:mt-5 sm:text-3xl font-bold leading-snug">{{ t('families.' + item.key + 'Focus') }}</h2>
      <p class="mb-6 mt-3 leading-7 text-slate-200">{{ t('families.' + item.key + 'Example') }}</p>
      <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-white/20 pt-3 text-sm font-semibold">
        <Link :href="url(item.path)" class="inline-flex min-h-11 items-center text-accent-300 underline underline-offset-4">{{ t('families.explore') }}<span class="sr-only"> · {{ t('families.' + item.key) }}</span></Link>
        <button type="button" class="rounded-lg border border-white/40 px-3 py-3 hover:bg-white/10" @click="openBooking">{{ t('hero.cta_book') }}</button>
      </div>
    </section>
  </div>
</template>
