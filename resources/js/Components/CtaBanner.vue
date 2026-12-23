<script setup>
import { Link } from '@inertiajs/vue3';
import Section from './layout/Section.vue';
import { useI18n } from '../composables/useI18n';
import { openBooking } from '../booking';

const { t, url, waLink } = useI18n();
const whatsappUrl = waLink();
</script>

<template>
  <Section bg="brand" class="relative overflow-hidden bg-[#081632]">
    <div class="relative mx-auto max-w-3xl text-center sm:py-6">
      <p v-reveal class="text-sm font-bold uppercase tracking-wider text-accent-300 rtl:tracking-normal">{{ t('cta.ready_to_start') }}</p>
      <h2 v-reveal class="mt-2 text-2xl font-extrabold tracking-tight text-white rtl:tracking-normal sm:text-4xl lg:text-5xl">{{ t('cta.title') }}</h2>
      <p v-reveal class="mt-3 sm:text-lg leading-relaxed text-slate-300">{{ t('cta.subtitle') }}</p>
      <div v-reveal class="mt-5 sm:mt-10 flex flex-wrap justify-center gap-3" style="transition-delay: 200ms">
        <Link :href="url('/contact')" class="btn btn-accent">{{ t('nav.contact') }}</Link>
        <a v-if="whatsappUrl" :href="whatsappUrl" target="_blank" rel="noopener" class="btn btn-accent group">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.454.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378 9.86 9.86 0 0 1-.399-.275 10.31 10.31 0 0 1-.437-.331c-.196-.17-.36-.345-.502-.535a7.6 7.6 0 0 0-.618-.84 7.29 7.29 0 0 1-.432-.522c-.28-.382-.498-.812-.634-1.269a6.48 6.48 0 0 1-.14-1.427c.008-.096.074-.448.344-1.135.27-.686.537-1.126.789-1.17.253-.044.532.228.62.558.09.33.395.954.778 1.038.382.084.677.02 1.003-.118.325-.137.543-.254.543-.254s.296.306.382.522c.086.216 1.774.803 4.741 1.777 2.031.662 3.198.634 3.365.63.405-.007.791-.269 1.123-.884.333-.615.432-1.48.432-2.65 0-.873-.218-1.569-.652-2.093zm-4.814-8.79C8.154 1.378 2 7.166 2 12.957c0 3.087 1.663 5.772 4.236 7.222.358.202.73.38 1.113.524C8.95 21.37 10.451 22 12 22c4.969 0 9-4.032 9-9s-4.031-9-9-9c-1.173 0-2.293.255-3.29.735zm.721 2.91c.43-.288.947-.363 1.317-.23.37.133.772.516 1.015 1.072.242.555.07 1.175-.333 1.452a7.78 7.78 0 0 1-2.492 1.574c-.39.137-.719.074-.884-.098a1.52 1.52 0 0 1-.363-1.866c.136-.365.682-.81 1.413-1.452z" />
          </svg>
          {{ t('hero.cta_whatsapp') }}
        </a>
        <button type="button" class="btn btn-ghost group" @click="openBooking">
          {{ t('hero.cta_book') }}
          <svg class="h-5 w-5 group-hover:translate-x-1 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </button>
      </div>
      
      <!-- Trust indicator -->
      <div v-reveal class="mt-10 flex flex-wrap items-center justify-center gap-6 text-sm text-slate-400" style="transition-delay: 300ms" role="list" :aria-label="t('cta.trust_indicators.delivered_in_english_arabic')">
        <div class="flex items-center gap-1.5" role="listitem">
          <svg class="h-4 w-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="10" /><path d="m8.5 12.5 2.5 2.5 4.5-5" />
          </svg>
          <span>{{ t('cta.trust_indicators.delivered_in_english_arabic') }}</span>
        </div>
      </div>
    </div>
  </Section>
</template>
