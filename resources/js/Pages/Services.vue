<script setup>
import CompactGroup from '../Components/layout/CompactGroup.vue';
import Spotlights from '../Components/services/Spotlights.vue';
import FamilyLinks from '../Components/services/FamilyLinks.vue';
import { Link } from '@inertiajs/vue3';
import ServicesGrid from '../Components/ServicesGrid.vue';
import SwDevGrid from '../Components/SwDevGrid.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import Section from '../Components/layout/Section.vue';
import SectionHeading from '../Components/layout/SectionHeading.vue';
import { useI18n } from '../composables/useI18n';
import { itServiceKeys } from '../data/services';
defineProps({ examples: Array });
const { t, url } = useI18n();
</script>
<template>
  
  <!-- Hero intro for Services page -->
  <Section bg="gradient" class="pt-12 pb-8">
    <div class="mx-auto max-w-3xl text-center">
      <p class="text-sm font-bold uppercase tracking-wider text-link rtl:tracking-normal">{{ t('services.intro_label') }}</p>
      <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-heading sm:text-4xl">{{ t('services.title') }}</h1>
      <p class="mt-4 text-lg leading-relaxed text-body max-w-2xl mx-auto">{{ t('services.page_subtitle') }}</p>
    </div>
  </Section>

  <div class="mx-auto max-w-6xl px-4 pt-7 text-heading sm:px-6"><FamilyLinks /></div>

  <!-- Zoho & ERP Services -->
  <Section id="zoho-erp" class="scroll-mt-24">
    <div class="mb-5 sm:mb-10">
      <SectionHeading v-reveal :title="t('services.zoho_title')" :subtitle="t('services.zoho_subtitle')" />
    </div>
    <ServicesGrid detailed />
    <Link :href="url('/contact')" class="btn btn-primary mt-7">{{ t('portfolio.start') }}</Link>
  </Section>

  <!-- Software Engineering -->
  <Section bg="white" id="sw-dev" class="scroll-mt-24">
    <div class="mb-5 sm:mb-10">
      <SectionHeading v-reveal :title="t('swdev.title')" :subtitle="t('swdev.subtitle')" />
    </div>
    <SwDevGrid detailed />
    <h3 class="mb-3 mt-8 font-bold text-heading">{{ t('families.project') }}</h3>
    <div class="flex flex-wrap gap-4">
      <Link v-for="item in examples" :key="item.slug" :href="url('/portfolio/' + item.slug)" class="font-semibold text-brand-700 underline underline-offset-4 dark:text-accent-300"><bdi>{{ item.name }}</bdi></Link>
    </div>
    <Link :href="url('/contact')" class="btn btn-primary mt-7">{{ t('portfolio.start') }}</Link>
  </Section>

  <Section><Spotlights /></Section>

  <Section id="analytics" class="scroll-mt-24">
    <SectionHeading :title="t('families.data')" :subtitle="t('families.report')" />
    <div class="mt-7 grid gap-5 md:grid-cols-3">
      <article v-for="n in [1, 3, 5]" :key="n" class="card">
        <h3 class="text-lg font-bold text-heading">{{ t('families.report' + n) }}</h3>
        <p class="mt-2 leading-7 text-body">{{ t('families.report' + (n + 1)) }}</p>
      </article>
    </div>
    <Link :href="url('/contact')" class="btn btn-primary mt-7">{{ t('portfolio.start') }}</Link>
  </Section>

  <!-- IT Services -->
  <Section bg="tint" id="itservices" class="scroll-mt-24">
    <div class="mb-5 sm:mb-10">
      <SectionHeading v-reveal :title="t('itservices.title')" :subtitle="t('itservices.subtitle')" />
    </div>
    <div v-reveal class="grid gap-3 sm:gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <article v-for="k in itServiceKeys" :id="'itservice-' + k" :key="k" class="card scroll-mt-24 hover:-translate-y-1 hover:border-accent/50 hover:shadow-xl transition-all duration-300">
        <h3 class="text-lg font-bold text-heading">{{ t(`itservices.items.${k}.title`) }}</h3>
        <p class="mt-2 leading-relaxed text-body">{{ t(`itservices.items.${k}.desc`) }}</p>
        <CompactGroup heading="div" :title="t('hero.details')" class="mt-2 text-sm font-semibold text-brand-700 dark:text-accent-300 sm:hidden">
          <ul class="sm:mt-4 list-disc space-y-1.5 ps-5 text-sm text-body">
            <li v-for="(p, j) in t(`itservices.items.${k}.points`)" :key="j" class="group/item transition-colors duration-200 hover:text-accent">{{ p }}</li>
          </ul>
        </CompactGroup>
      </article>
    </div>
    <Link :href="url('/contact')" class="btn btn-primary mt-7">{{ t('portfolio.start') }}</Link>
  </Section>

  <!-- Why Choose ZFlow - Trust Signals -->
  <Section bg="gradient">
    <div class="mx-auto max-w-4xl text-center mb-12">
      <SectionHeading v-reveal :title="t('why.title')" :subtitle="t('why.subtitle')" />
    </div>
    <div class="grid gap-3 sm:gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <div v-for="(p, i) in t('why.points')" :key="i" v-reveal="i * 100" class="group text-center p-6 rounded-2xl border border-line bg-card transition-all duration-300 hover:border-accent/50 hover:shadow-xl hover:-translate-y-1">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-accent/10 text-accent group-hover:bg-accent/20 group-hover:scale-105 transition-all duration-300">
          <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path v-if="i === 0" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            <path v-else-if="i === 1" d="M13 10V3L4 14h7v7l9-11h-7z" />
            <path v-else-if="i === 2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            <path v-else-if="i === 1" d="M13 10V3L4 14h7v7l9-11h-7z" />
            <path v-else-if="i === 2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            <path v-else d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20H2v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
          </svg>
        </div>
        <h3 class="font-bold text-heading">{{ p.title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-body">{{ p.desc }}</p>
      </div>
    </div>
  </Section>

  <CtaBanner />
</template>
