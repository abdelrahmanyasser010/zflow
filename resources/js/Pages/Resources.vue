<script setup>
import VideoFeed from '../Components/VideoFeed.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import Section from '../Components/layout/Section.vue';
import SectionHeading from '../Components/layout/SectionHeading.vue';
import { useI18n } from '../composables/useI18n';
defineProps({ videos: Array });
const { t } = useI18n();
</script>
<template>
  
  <!-- Hero intro for Resources page -->
  <Section bg="gradient" class="pt-12 pb-8">
    <div class="mx-auto max-w-3xl text-center">
      <p class="text-sm font-bold uppercase tracking-wider text-link rtl:tracking-normal">{{ t('resources.intro_label') }}</p>
      <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-heading sm:text-4xl">{{ t('resources.title') }}</h1>
      <p class="mt-4 text-lg leading-relaxed text-body max-w-2xl mx-auto">{{ t('resources.subtitle') }}</p>
    </div>
  </Section>

  <!-- Educational content when no videos -->
  <Section v-if="!videos.length">
    <div class="mx-auto max-w-3xl">
      <div class="rounded-2xl border border-line bg-card p-6 sm:p-8">
        <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-xl bg-accent/10 text-accent" aria-hidden="true">
          <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.074 4.056-4.82 7-9.542 7z" /></svg>
        </div>
        <h2 class="text-center text-2xl font-bold text-heading">{{ t('resources.no_videos_title') }}</h2>
        <p class="mt-3 text-center text-body">{{ t('resources.no_videos_desc') }}</p>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
          <article class="rounded-xl border border-line bg-card p-5 transition hover:border-accent/50 hover:shadow-lift">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-accent/10 text-accent" aria-hidden="true">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V17a2 2 0 01-2 2h-2m-6 0v-4m0-4h12"/></svg>
            </div>
            <h3 class="font-bold text-heading text-center">{{ t('resources.educational.erp_title') }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-body text-center">{{ t('resources.educational.erp_desc') }}</p>
          </article>
          <article class="rounded-xl border border-line bg-card p-5 transition hover:border-accent/50 hover:shadow-lift">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-accent/10 text-accent" aria-hidden="true">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            </div>
            <h3 class="font-bold text-heading text-center">{{ t('resources.educational.automation_title') }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-body text-center">{{ t('resources.educational.automation_desc') }}</p>
          </article>
          <article class="rounded-xl border border-line bg-card p-5 transition hover:border-accent/50 hover:shadow-lift">
            <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-accent/10 text-accent" aria-hidden="true">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 015.656 5.656l4-4z" /></svg>
            </div>
            <h3 class="font-bold text-heading text-center">{{ t('resources.educational.integration_title') }}</h3>
            <p class="mt-2 text-sm leading-relaxed text-body text-center">{{ t('resources.educational.integration_desc') }}</p>
          </article>
        </div>
        <div class="mt-6 text-center">
          <a href="https://www.youtube.com/@ZFlow.Solutions" target="_blank" rel="noopener" class="btn btn-outline inline-flex items-center gap-2">
            {{ t('resources.follow_youtube') }}
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.5 15.5v-7l6.3 3.5-6.3 3.5Z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </Section>

  <Section v-else>
    <SectionHeading as="h2" :title="t('videos.title')" :subtitle="t('videos.subtitle')" class="mb-10" />
    <VideoFeed :videos="videos" />
  </Section>

  <CtaBanner />
</template>
