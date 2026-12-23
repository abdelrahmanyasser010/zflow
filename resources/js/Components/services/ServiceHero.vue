<script setup>
import { Link } from '@inertiajs/vue3';
import Container from '../layout/Container.vue';
import { useI18n } from '../../composables/useI18n';
import { openBooking } from '../../booking';
import FamilyIcon from './FamilyIcon.vue';
import FlowArtwork from './FlowArtwork.vue';

const props = defineProps({ family: String, title: String, description: String });
const bookingService = () => ({ zoho: 'zoho_erp', ai: 'ai_automation', mobile: 'mobile_app', software: 'custom_software', web: 'website_ecommerce', it: 'it_services' }[props.family] ?? null);
const { t, url, waLink } = useI18n();
</script>

<template>
  <section class="intro relative isolate overflow-hidden bg-[#081632] text-white">
    <Container class="grid items-center gap-5 py-7 sm:py-12 lg:py-16 lg:grid-cols-[1.2fr_1fr]">
      <div>
        <Link v-if="family" :href="url('/services')" class="inline-flex items-center gap-2 text-sm font-bold text-accent-300 hover:underline">
          <span aria-hidden="true" class="rtl:rotate-180">←</span>{{ t('services.title') }}
        </Link>
        <p v-else class="flex items-center gap-3 text-sm font-medium text-teal-200"><span class="h-0.5 w-7 bg-accent-400" />{{ t('hero.badge') }}</p>
        <h1 class="mt-4 text-balance font-bold sm:mt-6">
          <span>{{ title }}</span>
          <span v-if="!family" class="block text-teal-300">{{ t('hero.impact') }}</span>
        </h1>
        <p class="intro-copy mt-3 max-w-xl text-pretty text-base leading-relaxed sm:mt-5 text-slate-200 sm:text-lg sm:leading-8">{{ description }}</p>
        <div class="intro-actions mt-5 grid grid-cols-2 gap-2 sm:mt-7 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
          <button type="button" class="btn max-sm:px-1 max-sm:text-[0.9375rem] bg-accent-400 text-brand-950 hover:bg-accent-300 focus-visible:outline-white" @click="openBooking(bookingService())"><span aria-hidden="true" class="sm:hidden">{{ t('hero.book_short') }}</span><span class="max-sm:sr-only">{{ t('hero.cta_book') }}</span></button>
          <Link :href="url(family ? '/contact' : '/portfolio')" class="btn max-sm:px-1 max-sm:text-[0.9375rem] border border-white/40 text-white hover:bg-white/10 focus-visible:outline-white"><span v-if="family">{{ t('nav.contact') }}</span><template v-else><span aria-hidden="true" class="sm:hidden">{{ t('hero.work_short') }}</span><span class="max-sm:sr-only">{{ t('hero.work') }}</span></template></Link>
          <a v-if="!family && waLink()" :href="waLink()" target="_blank" rel="noopener noreferrer" class="col-span-2 px-2 py-3 text-sm font-semibold text-accent-200 underline">{{ t('hero.cta_whatsapp') }}</a>
        </div>
      </div>
      <FamilyIcon v-if="family" :family="family" class="hero-mark mx-auto hidden w-56 text-accent-300 lg:block" />
      <FlowArtwork v-else />
    </Container>
  </section>
</template>
