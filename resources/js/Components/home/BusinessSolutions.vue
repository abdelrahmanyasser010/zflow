<script setup>
import Section from '../layout/Section.vue';
import SectionHeading from '../layout/SectionHeading.vue';
import { useI18n } from '../../composables/useI18n';
import { Link } from '@inertiajs/vue3';

const { t, url } = useI18n();
</script>

<template>
  <Section id="zoho-erp">
    <div class="mb-8">
      <SectionHeading v-reveal :title="t('solutions.title')" :subtitle="t('solutions.subtitle')" />
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <article v-for="(s, i) in t('solutions.items')" :key="i" v-reveal="(i % 3) * 90" class="group relative card border-t-2 border-t-accent transition-all duration-300 hover:-translate-y-1 hover:border-accent/60 hover:shadow-xl">
        <!-- Accent top bar animation -->
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-accent to-accent/30 rounded-t-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true" />
        
        <h3 class="text-lg font-bold text-heading">{{ s.title }}</h3>
        <p class="mt-2 leading-relaxed text-body">{{ s.desc }}</p>
        <ul class="mt-4 list-disc space-y-1.5 ps-5 text-sm text-body">
          <li v-for="(p, pi) in s.points" :key="pi" class="group/item relative pl-2 transition-colors duration-200 group-hover/item:text-accent">{{ p }}</li>
        </ul>
      </article>
    </div>
    <div class="mt-10 text-center" v-reveal>
      <Link :href="url('/solutions')" class="btn btn-outline inline-flex items-center gap-2">
        {{ t('solutions.explore') }}
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
          <path d="M5 12h14M12 5l7 7-7 7" />
        </svg>
      </Link>
    </div>
  </Section>
</template>
