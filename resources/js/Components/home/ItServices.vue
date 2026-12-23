<script setup>
import Section from '../layout/Section.vue';
import SectionHeading from '../layout/SectionHeading.vue';
import { useI18n } from '../../composables/useI18n';
import { Link } from '@inertiajs/vue3';
import { itServiceKeys } from '../../data/services';

const { t, url } = useI18n();
</script>

<template>
  <Section id="it-services" bg="tint">
    <div class="mb-8">
      <SectionHeading v-reveal :title="t('itservices.title')" :subtitle="t('itservices.subtitle')" />
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <article v-for="(k, i) in itServiceKeys" :key="k" v-reveal="(i % 4) * 90" class="group relative card transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:shadow-xl">
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-accent to-accent/30 rounded-t-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true" />
        
        <h3 class="font-bold text-heading">{{ t(`itservices.items.${k}.title`) }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-body">{{ t(`itservices.items.${k}.desc`) }}</p>
        <ul class="mt-4 list-disc space-y-1.5 ps-5 text-sm text-body">
          <li v-for="(p, pi) in t(`itservices.items.${k}.points`)" :key="pi" class="group/item relative pl-2 transition-colors duration-200 group-hover/item:text-accent">{{ p }}</li>
        </ul>
      </article>
    </div>
    <div class="mt-10 text-center" v-reveal>
      <Link :href="url('/services#itservices')" class="btn btn-outline inline-flex items-center gap-2">
        {{ t('itservices.explore') }}
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg>
      </Link>
    </div>
  </Section>
</template>
