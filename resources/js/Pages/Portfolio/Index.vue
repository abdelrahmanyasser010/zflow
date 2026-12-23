<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import Container from '../../Components/layout/Container.vue';
import ProjectGrid from '../../Components/portfolio/ProjectGrid.vue';

const props = defineProps({ projects: Array, categories: Array, category: String, query: String, page: Number, pages: Number, total: Number });
const { t, url } = useI18n();
const search = ref(props.query);
watch(() => props.query, value => { search.value = value; });
const locationFor = (category, query, page = 1) => {
  const params = new URLSearchParams();
  if (query) params.set('q', query);
  if (category) params.set('category', category);
  if (page > 1) params.set('page', page);
  return url('/portfolio') + (params.size ? '?' + params : '');
};
const apply = category => router.get(locationFor(category, search.value.trim()), {}, { preserveScroll: true, preserveState: true });
</script>

<template>
  <div class="portfolio">
    <header class="relative isolate overflow-hidden bg-[#081632] py-6 text-white sm:py-10">
      <svg aria-hidden="true" class="absolute inset-y-0 end-0 -z-10 h-full opacity-10 lg:opacity-40 rtl:-scale-x-100" viewBox="0 0 620 300" fill="none">
        <path v-for="n in 12" :key="n" :transform="'translate(' + (n*17) + ' 0)'" d="M0 320 246 74Q263 57 280 74L385 179Q402 196 419 179L630 -32" stroke="#67e8f9" :opacity="n/17" />
      </svg>
      <Container>
        <nav :aria-label="t('portfolio.crumbs')" class="mb-4 flex gap-3 text-sm text-brand-200">
          <Link :href="url()" class="hover:underline">{{ t('nav.home') }}</Link><span aria-hidden="true">/</span>
          <span aria-current="page">{{ t('nav.portfolio') }}</span>
        </nav>
        <div class="flex flex-wrap items-end justify-between gap-4 sm:gap-6">
          <div class="max-w-3xl">
            <h1 class="text-balance text-3xl font-extrabold leading-tight ltr:tracking-tight sm:text-4xl lg:text-5xl rtl:leading-snug">{{ t('portfolio.title') }}</h1>
            <p class="mt-3 max-w-2xl text-base leading-7 sm:text-lg text-brand-100">{{ t('portfolio.intro') }}</p>
          </div>
          <Link :href="url('/contact')" class="btn bg-accent-400 text-brand-950 hover:bg-accent-300">{{ t('portfolio.start') }}</Link>
        </div>
      </Container>
    </header>
    <Container class="py-7 sm:py-9">
      <form role="search" class="flex flex-wrap items-center gap-3" @submit.prevent="apply(category)">
        <div class="relative w-full min-w-0 sm:flex-1 sm:max-w-md">
          <svg aria-hidden="true" class="absolute start-4 top-3.5 h-5 w-5 text-body" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg>
          <input v-model="search" type="search" maxlength="100" class="field h-12 ps-12 placeholder:text-body" :placeholder="t('portfolio.search')" :aria-label="t('portfolio.search')">
        </div>
        <button class="btn btn-primary h-12 grow sm:grow-0" type="submit">{{ t('portfolio.submit') }}</button>
        <Link v-if="category || query" :href="url('/portfolio')" preserve-scroll class="grid min-h-12 grow place-items-center rounded-lg border border-line bg-card px-3 text-sm font-semibold text-heading hover:border-brand-400 sm:grow-0">{{ t('portfolio.clear') }}</Link>
      </form>
      <select class="field mt-4 h-12 px-3 sm:hidden" :aria-label="t('portfolio.filter')" :value="category" @change="apply($event.target.value)">
        <option v-for="key in ['', ...categories]" :key="key" :value="key">{{ t('portfolio.' + (key || 'all')) }}</option>
      </select>
      <div role="group" :aria-label="t('portfolio.filter')" class="mt-5 hidden flex-wrap gap-2 sm:flex">
        <button v-for="key in ['', ...categories]" :key="key" type="button" :aria-pressed="category === key"
          class="filter-chip rounded-md border px-3 py-2.5 text-sm font-semibold"
          :class="category === key ? 'border-brand bg-brand text-white dark:border-accent-300 dark:bg-accent-300 dark:text-brand-950' : 'border-line bg-card text-body hover:border-brand-400'"
          @click="apply(key)">{{ t('portfolio.' + (key || 'all')) }}</button>
      </div>
      <p class="my-5 text-sm font-semibold text-body" role="status">{{ t('portfolio.results') }} · {{ total }}</p>
      <ProjectGrid v-if="projects.length" :projects="projects" />
      <p v-else class="rounded-2xl border border-line bg-card px-6 py-14 text-center text-body">{{ t('portfolio.empty') }}</p>
      <nav v-if="pages > 1" class="mt-10 flex flex-wrap items-center justify-center gap-2 text-sm font-semibold text-heading" :aria-label="t('portfolio.pages')">
        <Link v-if="page > 1" rel="prev" :href="locationFor(category, query, page-1)" class="inline-flex min-h-11 items-center p-2">{{ t('portfolio.previous') }}</Link>
        <Link v-for="n in pages" :key="n" :href="locationFor(category, query, n)" :aria-label="t('portfolio.page') + ' ' + n" :aria-current="page === n ? 'page' : undefined"
          class="grid h-11 w-11 place-items-center rounded-lg border border-line" :class="page === n ? 'bg-brand text-white' : 'bg-card hover:border-brand-400'">{{ n }}</Link>
        <Link v-if="page < pages" rel="next" :href="locationFor(category, query, page+1)" class="inline-flex min-h-11 items-center p-2">{{ t('portfolio.next') }}</Link>
      </nav>
    </Container>
  </div>
</template>
