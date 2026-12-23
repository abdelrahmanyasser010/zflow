<script setup>
import FamilyGrid from '../Components/services/FamilyGrid.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import Section from '../Components/layout/Section.vue';
import SectionHeading from '../Components/layout/SectionHeading.vue';
import { useI18n } from '../composables/useI18n';
const { t } = useI18n();
</script>
<template>
  
  <!-- Hero -->
  <Section bg="gradient" class="pt-16 pb-12">
    <div class="mx-auto max-w-3xl text-center">
      <p class="text-sm font-bold uppercase tracking-wider text-link rtl:tracking-normal">{{ t('about.intro_label') }}</p>
      <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-heading sm:text-4xl">{{ t('about.title') }}</h1>
      <p class="mt-4 text-lg leading-relaxed text-body max-w-2xl mx-auto">{{ t('about.intro') }}</p>
    </div>
  </Section>

  <!-- Mission & Approach -->
  <Section>
    <div class="mx-auto max-w-4xl">
      <div class="grid gap-8 lg:grid-cols-2">
        <div>
          <SectionHeading v-reveal :title="t('about.mission_title')" />
          <p class="mt-4 leading-relaxed text-body">{{ t('about.mission') }}</p>
        </div>
        <div>
          <SectionHeading v-reveal :title="t('about.approach_title')" />
          <p class="mt-4 leading-relaxed text-body">{{ t('about.approach') }}</p>
        </div>
      </div>
    </div>
  </Section>

  <!-- Capabilities -->
  <Section bg="white">
    <SectionHeading :title="t('about.capabilities_title')" class="mb-8" />
    <FamilyGrid />
  </Section>

  <!-- How We Work -->
  <Section bg="tint">
    <div class="mx-auto max-w-4xl">
      <SectionHeading v-reveal :title="t('about.process_title')" class="mb-10" />
      <ol class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <li v-for="(p, i) in t('about.process_items')" :key="p.title" v-reveal="i * 100" class="group relative card p-4 sm:p-6 transition-all duration-300 hover:-translate-y-1 hover:border-accent/50 hover:shadow-xl">
          <div class="absolute -top-3 left-6 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-card border-2 border-accent text-link font-extrabold text-lg rtl:tracking-normal lg:left-1/2 lg:-translate-x-1/2">
            {{ String(i + 1).padStart(2, '0') }}
          </div>
          <div class="pt-6">
            <h3 class="font-bold text-heading">{{ p.title }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-body">{{ p.desc }}</p>
          </div>
          <div class="absolute inset-x-0 bottom-0 h-1 bg-gradient-to-r from-accent to-accent/30 rounded-b-lg scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left rtl:origin-right" aria-hidden="true" />
        </li>
      </ol>
    </div>
  </Section>

  <!-- Why ZFlow -->
  <Section bg="gradient">
    <div class="mx-auto max-w-4xl text-center mb-12">
      <SectionHeading v-reveal :title="t('about.why_title')" :subtitle="t('about.why_subtitle')" />
    </div>
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <div v-for="(p, i) in t('about.why_points')" :key="i" v-reveal="i * 100" class="group text-center p-6 rounded-2xl border border-line bg-card transition-all duration-300 hover:border-accent/50 hover:shadow-xl hover:-translate-y-1">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-accent/10 text-accent group-hover:bg-accent/20 group-hover:scale-105 transition-all duration-300" aria-hidden="true">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path v-if="i === 0" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            <path v-else-if="i === 1" d="M13 10V3L4 14h7v7l9-11h-7z" />
            <path v-else-if="i === 2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            <path v-else-if="i === 1" d="M13 10V3L4 14h7v7l9-11h-7z" />
            <path v-else-if="i === 2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            <path v-else d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <h3 class="font-bold text-heading">{{ p.title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-body">{{ p.desc }}</p>
      </div>
    </div>
  </Section>

  <!-- Zoho Relationship -->
  <Section bg="white">
    <div class="mx-auto max-w-3xl text-center">
      <SectionHeading v-reveal :title="t('about.status_title')" class="mb-6" />
      <p v-reveal class="leading-relaxed text-body">{{ t('about.status') }}</p>
    </div>
  </Section>

  <CtaBanner />
</template>
