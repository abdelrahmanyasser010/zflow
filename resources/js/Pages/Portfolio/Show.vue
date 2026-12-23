<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import Container from '../../Components/layout/Container.vue';
import ProjectGrid from '../../Components/portfolio/ProjectGrid.vue';
import ProjectGallery from '../../Components/portfolio/ProjectGallery.vue';

defineProps({ project: Object, related: Array });
const { t, url } = useI18n();
</script>

<template>
  <Container class="portfolio py-7 sm:py-10">
    <nav :aria-label="t('portfolio.crumbs')" class="mb-8 flex flex-wrap gap-3 text-sm text-body">
      <Link :href="url()" class="hover:underline">{{ t('nav.home') }}</Link><span aria-hidden="true">/</span>
      <Link :href="url('/portfolio')" class="hover:underline">{{ t('nav.portfolio') }}</Link><span aria-hidden="true">/</span>
      <bdi aria-current="page">{{ project.name }}</bdi>
    </nav>
    <article>
      <header class="grid items-center gap-4 sm:gap-7 case-intro border-b border-line pb-7 sm:pb-12" :class="{ 'lg:grid-cols-2': project.gallery.length }">
        <div>
          <Link class="rounded-full bg-cyan-50 px-3 py-1.5 text-sm font-semibold text-cyan-900 hover:underline dark:bg-cyan-950 dark:text-cyan-200" :href="url('/portfolio?category=' + project.category)">{{ t('portfolio.' + project.category) }}</Link>
          <h1 class="mt-5 text-balance text-3xl font-extrabold leading-tight text-heading sm:text-4xl xl:text-5xl rtl:leading-relaxed"><bdi>{{ project.name }}</bdi></h1>
          <p class="mt-3 leading-7 sm:mt-5 sm:text-lg sm:leading-8 text-body">{{ project.summary }}</p>
          <dl class="mt-6 border-t border-line pt-5 flex flex-wrap gap-x-10 gap-y-4">
            <div v-for="key in ['industry', 'platform']" :key="key">
              <dt class="text-sm text-body">{{ t('portfolio.' + key) }}</dt>
              <dd class="mt-1 font-semibold text-heading"><bdi>{{ project[key] }}</bdi></dd>
            </div>
          </dl>
          <a v-if="project.slug === 'roadik'" class="btn btn-primary mt-5"
            href="https://play.google.com/store/apps/details?id=com.goroadik.app" rel="noreferrer">
            {{ t('portfolio.google_play') }}
          </a>
        </div>
        <ProjectGallery v-if="project.gallery.length" :key="project.slug" :images="project.gallery" />
      </header>
      <div v-if="project.overview" class="mt-6 grid items-start gap-5 sm:mt-10 sm:gap-10 lg:grid-cols-3">
        <div class="divide-y divide-line lg:col-span-2">
          <section v-reveal v-for="key in ['overview', 'challenge', 'solution']" :key="key" class="py-6 first:pt-0 last:pb-0">
            <h2 class="text-2xl font-bold text-heading">{{ t('portfolio.' + key) }}</h2>
            <p class="mt-3 leading-8 text-body">{{ project[key] }}</p>
          </section>
        </div>
        <section class="border-t-2 border-teal-500 pt-5 lg:ms-4">
          <h2 class="text-xl font-bold text-heading">{{ t('workflow.scope') }}</h2>
          <ul class="mt-3 divide-y divide-line text-body">
            <li v-for="feature in project.features" :key="feature" class="flex items-start gap-3 py-3 leading-7">
              <svg viewBox="0 0 20 20" class="mt-1 h-5 w-5 shrink-0 text-teal-700 dark:text-teal-300" aria-hidden="true">
                <circle cx="10" cy="10" r="10" fill="currentColor" opacity=".12"/>
                <path d="m5 10 3 3 7-7" stroke="currentColor" fill="none" stroke-width="2"/>
              </svg>
              {{ feature }}
            </li>
          </ul>
          <template v-if="project.technologies.length">
            <h2 class="mt-7 border-t border-line pt-6 text-xl font-bold text-heading">{{ t('portfolio.technology') }}</h2>
            <ul class="mt-3 flex flex-wrap gap-2">
              <li v-for="tech in project.technologies" :key="tech" class="rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-sm font-semibold text-brand-900 dark:border-brand-700 dark:bg-brand-950 dark:text-brand-200"><bdi>{{ tech }}</bdi></li>
            </ul>
          </template>
        </section>
      </div>
    </article>
    <section class="my-10 flex flex-wrap items-center justify-between gap-5 border-y border-line py-7 sm:my-14">
      <h2 class="text-2xl font-bold text-heading">{{ t('portfolio.cta') }}</h2>
      <Link :href="url('/contact')" class="btn btn-primary">{{ t('portfolio.start') }}</Link>
    </section>
    <section v-if="related.length">
      <h2 class="mb-6 text-2xl font-bold text-heading">{{ t('portfolio.related') }}</h2>
      <ProjectGrid :projects="related" heading="h3" />
    </section>
  </Container>
</template>
