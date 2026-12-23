<script setup>
import Container from '../layout/Container.vue';
import { useI18n } from '../../composables/useI18n';

const { t } = useI18n();
</script>

<template>
  <section class="relative border-b border-line bg-card overflow-hidden">
    <!-- Subtle top accent line -->
    <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-accent/40 to-transparent" aria-hidden="true" />
    
    <Container class="py-10 sm:py-14">
      <div class="mx-auto max-w-4xl text-center mb-10 sm:mb-12">
        <p v-reveal class="text-sm font-bold uppercase tracking-wider text-accent-700 rtl:tracking-normal dark:text-accent-400">{{ t('trust.bar.eyebrow') }}</p>
        <h2 v-reveal class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-heading">{{ t('trust.bar.title') }}</h2>
        <p v-reveal class="mt-3 text-lg text-body">{{ t('trust.bar.subtitle') }}</p>
      </div>
      
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <article v-for="(item, i) in t('trust.items')" :key="i" v-reveal="i * 100" class="group relative rounded-2xl border border-line bg-card p-6 sm:p-7 transition-all duration-300 hover:border-accent/50 hover:shadow-lift hover:-translate-y-1">
          <!-- Accent top bar -->
          <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-accent/50 to-accent rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300" aria-hidden="true" />
          
          <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-accent/10 text-accent group-hover:bg-accent/20 group-hover:scale-105 transition-all duration-300" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-6 w-6" aria-hidden="true">
              <circle cx="12" cy="12" r="10" /><path d="m8.5 12.5 2.5 2.5 4.5-5" />
            </svg>
          </div>
          <h3 class="mt-4 font-bold text-heading">{{ item.title }}</h3>
          <p class="mt-2 leading-relaxed text-body">{{ item.desc }}</p>
          
          <!-- Subtle hover glow -->
          <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-accent/5 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none" aria-hidden="true" />
        </article>
      </div>
    </Container>
  </section>
</template>
