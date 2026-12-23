<script setup>
import CompactGroup from '../Components/layout/CompactGroup.vue';
import FamilyLinks from '../Components/services/FamilyLinks.vue';
import Section from '../Components/layout/Section.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import { useI18n } from '../composables/useI18n';
import { solutionAnchors } from '../data/navigation';
const { t, url } = useI18n();
</script>
<template>
  
  <!-- Hero intro for Solutions page -->
  <Section bg="gradient" class="pt-12 pb-8">
    <div class="mx-auto max-w-3xl text-center">
      <p class="text-sm font-bold uppercase tracking-wider text-link rtl:tracking-normal">{{ t('solutions.intro_label') }}</p>
      <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-heading sm:text-4xl">{{ t('solutions.title') }}</h1>
      <p class="mt-4 text-lg leading-relaxed text-body max-w-2xl mx-auto">{{ t('solutions.subtitle') }}</p>
    </div>
  </Section>

  <!-- Business Challenges Grid -->
  <Section>
    <div class="grid gap-3 sm:gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <article v-for="(s, i) in t('solutions.items')" :id="'need-' + solutionAnchors[i]" :key="i" v-reveal="(i % 3) * 90" class="relative group card scroll-mt-24 hover:-translate-y-1 hover:border-accent/50 hover:shadow-xl transition-all duration-300">
        <!-- Accent top bar animation -->
        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-accent to-accent/30 rounded-t-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true" />
        
        <h2 class="text-lg font-bold text-heading">{{ s.title }}</h2>
        <p class="mt-2 leading-relaxed text-body">{{ s.desc }}</p>
        <CompactGroup heading="div" :title="t('hero.details')" class="mt-2 text-sm font-semibold text-brand-700 dark:text-accent-300 sm:hidden">
          <ul class="sm:mt-4 list-disc space-y-1.5 ps-5 text-sm text-body">
            <li v-for="(p, j) in s.points" :key="j" class="group/item transition-colors duration-200 hover:text-accent">{{ p }}</li>
          </ul>
        </CompactGroup>
      </article>
    </div>
    
    <!-- Service Pillars CTA -->
    <div class="mt-12" v-reveal>
      <div class="mx-auto max-w-4xl text-center">
        <p class="text-sm font-bold uppercase tracking-wider text-link rtl:tracking-normal mb-4">{{ t('solutions.delivery_intro') }}</p>
        <h2 class="text-2xl font-extrabold tracking-tight text-heading mb-6">{{ t('solutions.delivery_title') }}</h2>
        <FamilyLinks class="text-heading" />
        <div class="mt-8 text-center">
          <a :href="url('/services')" class="btn btn-primary inline-flex items-center gap-2">
            {{ t('solutions.explore_services') }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
              <path d="M5 12h14M12 5l7 7-7 7" />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </Section>

  <CtaBanner />
</template>
