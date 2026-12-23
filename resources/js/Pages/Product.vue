<script setup>
import CompactGroup from '../Components/layout/CompactGroup.vue';
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Container from '../Components/layout/Container.vue';
import Section from '../Components/layout/Section.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import CompareTable from '../Components/products/detail/CompareTable.vue';
import { useI18n } from '../composables/useI18n';
import { openBooking } from '../booking';
import { productCategories, productBundles } from '../data/products';

// Shared, content-driven product detail page. The page receives a slug; all
// copy lives under `products.pages.<slug>` in the lang files, so new product
// pages are a route entry + content — never another hand-built template.
const props = defineProps({ slug: { type: String, required: true } });

const { t, url } = useI18n();

// The catalog record (name, official icon, official site) for this product.
const app = computed(() => {
  const products = [...productBundles, ...productCategories.flatMap((c) => c.products)];
  return products.find((p) => p.key === props.slug) ?? null;
});

const c = (key) => t(`products.pages.${props.slug}.${key}`);
const list = (key) => t(`products.pages.${props.slug}.${key}`) ?? [];
const ui = (key) => t(`products.ui.${key}`);
</script>

<template>

  <!-- Breadcrumb -->
  <div class="bg-surface">
    <Container class="pt-5">
      <nav class="flex flex-wrap items-center gap-1.5 text-sm text-muted" :aria-label="ui('breadcrumb')">
        <Link :href="url()" class="transition hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">{{ t('nav.home') }}</Link>
        <span aria-hidden="true">/</span>
        <Link :href="url('/zoho')" class="transition hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400">{{ t('nav.products') }}</Link>
        <span aria-hidden="true">/</span>
        <span class="font-semibold text-heading" aria-current="page" dir="ltr">{{ app?.name }}</span>
      </nav>
    </Container>
  </div>

  <!-- 1 · Product hero -->
  <section class="bg-brand-dark text-white">
    <Container class="py-8 sm:py-12 lg:py-16">
      <div class="grid items-center gap-5 sm:gap-10 lg:grid-cols-2">
        <div>
          <div class="flex items-center gap-4">
            <span v-if="app?.icon" class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-2 ring-1 ring-white/20">
              <img :src="app.icon" alt="" width="40" height="40" class="h-10 w-10" />
            </span>
            <p class="text-xl font-extrabold" dir="ltr">{{ app?.name }}</p>
          </div>
          <h1 class="mt-6 text-3xl font-extrabold leading-tight tracking-tight rtl:tracking-normal sm:text-4xl">{{ c('hero.headline') }}</h1>
          <p class="mt-3 sm:mt-5 sm:text-lg leading-relaxed text-slate-300">{{ c('hero.sub') }}</p>
          <div class="mt-8 flex flex-wrap items-center gap-3">
            <button type="button" class="btn btn-accent" @click="openBooking">{{ t('nav.cta') }}</button>
            <a v-if="app?.site" :href="app.site" target="_blank" rel="noopener" class="btn btn-ghost">
              {{ ui('visit_site') }}
              <svg class="h-4 w-4 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7m0 0H8m9 0v9"/></svg>
            </a>
          </div>
        </div>

        <!-- 2 · Business challenges -->
        <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-6 sm:p-8">
          <CompactGroup :title="ui('challenges_title')" class="text-lg font-bold text-white">
            <ul class="mt-4 space-y-4">
              <li v-for="(item, i) in list('challenges.items')" :key="i" class="flex gap-3.5">
                <span class="mt-1 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-accent/40 bg-accent/10 text-accent" aria-hidden="true">
                  <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                </span>
                <div>
                  <h3 class="font-semibold text-white">{{ item.title }}</h3>
                  <p class="mt-1 text-sm leading-relaxed text-slate-300">{{ item.desc }}</p>
                </div>
              </li>
            </ul>
          </CompactGroup>
        </div>
      </div>
    </Container>
  </section>

  <!-- 3 · Why this application -->
  <Section bg="white">
      <h2 class="text-2xl font-bold text-heading sm:text-3xl">{{ ui('why_title') }}</h2>
      <div class="mt-5 grid gap-4 sm:mt-8 sm:gap-6 sm:grid-cols-2">
        <div v-for="(item, i) in list('why.items')" :key="i" v-reveal="(i % 2) * 90" class="flex gap-4">
          <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-accent/15 text-accent-700 dark:text-accent-300" aria-hidden="true">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
          </span>
          <div>
            <h3 class="font-bold text-heading">{{ item.title }}</h3>
            <p class="mt-1.5 leading-relaxed text-body">{{ item.desc }}</p>
          </div>
        </div>
      </div>
  </Section>

  <!-- 4 · Core features -->
  <Section>
      <h2 class="text-2xl font-bold text-heading sm:text-3xl">{{ ui('features_title') }}</h2>
      <p class="mt-2 max-w-2xl text-body">{{ ui('features_note') }}</p>
      <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <article v-for="(f, i) in list('features')" :key="i" v-reveal="(i % 3) * 90" class="card flex flex-col p-5 transition duration-200 hover:-translate-y-1 hover:border-accent/50 hover:shadow-lift">
          <h3 class="font-bold text-heading">{{ f.name }}</h3>
          <p class="mt-1 text-sm font-semibold text-accent-700 dark:text-accent-300">{{ f.benefit }}</p>
          <p class="mt-2 flex-1 text-sm leading-relaxed text-body">{{ f.desc }}</p>
        </article>
      </div>
  </Section>

  <!-- 5 · Practical use cases -->
  <Section bg="white">
      <h2 class="text-2xl font-bold text-heading sm:text-3xl">{{ ui('use_cases_title') }}</h2>
      <div class="mt-5 grid gap-4 sm:mt-8 sm:gap-6 lg:grid-cols-3">
        <div v-for="(u, i) in list('use_cases.items')" :key="i" v-reveal="i * 90" class="flex gap-4">
          <span class="text-2xl font-extrabold text-link" aria-hidden="true">{{ String(i + 1).padStart(2, '0') }}</span>
          <div>
            <h3 class="font-bold text-heading">{{ u.title }}</h3>
            <p class="mt-1.5 text-sm leading-relaxed text-body">{{ u.desc }}</p>
          </div>
        </div>
      </div>
      <p class="mt-6 text-xs text-muted">{{ ui('use_cases_note') }}</p>
  </Section>

  <!-- 6 · Integrations -->
  <Section>
      <CompactGroup :title="ui('integrations_title')" class="text-2xl font-bold text-heading sm:text-3xl">
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
          <div v-for="(item, i) in list('integrations.items')" :key="i" v-reveal="(i % 3) * 90" class="rounded-xl border border-line bg-card p-4 transition duration-200 hover:border-accent/50">
            <h3 class="font-semibold text-heading">{{ item.name }}</h3>
            <p class="mt-1 text-sm leading-relaxed text-body">{{ item.desc }}</p>
          </div>
        </div>
      </CompactGroup>
  </Section>

  <!-- 7 · Comparison with alternatives -->
  <Section bg="white">
      <CompactGroup :title="ui('comparison_title')" class="text-2xl font-bold text-heading sm:text-3xl">
        <p class="mt-2 max-w-3xl text-body">{{ c('comparison.intro') }}</p>
        <div class="mt-8">
          <CompareTable :columns="c('comparison.columns')" :rows="c('comparison.rows')" />
        </div>
        <p class="mt-4 text-xs leading-relaxed text-muted">{{ c('comparison.note') }}</p>
      </CompactGroup>
  </Section>

  <!-- 8 · Which product fits your business -->
  <Section>
      <CompactGroup :title="ui('fits_title')" class="text-2xl font-bold text-heading sm:text-3xl">
        <div class="mt-5 grid gap-4 sm:mt-8 sm:gap-6 lg:grid-cols-2">
          <div v-reveal class="rounded-2xl border border-accent/40 bg-accent/5 p-6">
            <h3 class="font-bold text-heading">{{ c('recommendation.when_zoho.title') }}</h3>
            <ul class="mt-4 space-y-3">
              <li v-for="(item, i) in list('recommendation.when_zoho.items')" :key="i" class="flex gap-3 text-body">
                <svg class="mt-1 h-4 w-4 shrink-0 text-link" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                <span class="leading-relaxed">{{ item }}</span>
              </li>
            </ul>
          </div>
          <div v-reveal="90" class="rounded-2xl border border-line bg-elevated/40 p-6">
            <h3 class="font-bold text-heading">{{ c('recommendation.when_other.title') }}</h3>
            <ul class="mt-4 space-y-3">
              <li v-for="(item, i) in list('recommendation.when_other.items')" :key="i" class="flex gap-3 text-body">
                <svg class="mt-1 h-4 w-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6m0 4h.01"/><circle cx="12" cy="12" r="9"/></svg>
                <span class="leading-relaxed">{{ item }}</span>
              </li>
            </ul>
          </div>
        </div>
        <button type="button" class="btn btn-primary mt-10 rounded-full" @click="openBooking">{{ ui('fits_cta') }}</button>
      </CompactGroup>
  </Section>

  <!-- 9 · FAQs -->
  <Section bg="white" size="narrow">
      <h2 class="text-2xl font-bold text-heading sm:text-3xl">{{ ui('faq_title') }}</h2>
      <div class="mt-8 space-y-3">
        <details v-for="(f, i) in list('faq')" :key="i" v-reveal class="group rounded-xl border border-line bg-surface px-5 py-4 transition open:border-accent/40">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400 [&::-webkit-details-marker]:hidden">
            {{ f.q }}
            <svg class="h-4 w-4 shrink-0 text-muted transition-transform duration-200 group-open:rotate-45" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
          </summary>
          <p class="mt-3 leading-relaxed text-body">{{ f.a }}</p>
        </details>
      </div>
  </Section>

  <!-- 10 · Final CTA (existing booking flow) -->
  <CtaBanner />
</template>
