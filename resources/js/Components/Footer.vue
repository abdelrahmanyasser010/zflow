<script setup>
import CompactGroup from './layout/CompactGroup.vue';
import CollectionNotice from './CollectionNotice.vue';
import BrandLogo from './BrandLogo.vue';
import { useForm, Link } from '@inertiajs/vue3';
import Container from './layout/Container.vue';
import { useI18n } from '../composables/useI18n';
import { navLinks, serviceFamilies } from '../data/navigation';

const { t, url, locale } = useI18n();

const socialLinks = [
  {
    name: 'LinkedIn',
    href: 'https://www.linkedin.com/company/zflow-solutions',
    icon: 'M3 2h18a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1Zm2 7v10h3V9Zm1.5-4.8a1.8 1.8 0 1 0 0 3.6 1.8 1.8 0 0 0 0-3.6ZM10 9v10h3v-5.2c0-3 3.2-3.2 3.2 0V19h3v-5.9c0-5.1-4.4-5.1-6.3-2.8V9Z',
  },
  {
    name: 'Instagram',
    href: 'https://www.instagram.com/zflow.solutions/',
    icon: 'M8 2h8q6 0 6 6v8q0 6-6 6H8q-6 0-6-6V8q0-6 6-6Zm0 2q-4 0-4 4v8q0 4 4 4h8q4 0 4-4V8q0-4-4-4ZM12 7a5 5 0 1 0 0 10 5 5 0 1 0 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 1 0 0-6Zm5.4-3.6a1.2 1.2 0 1 0 0 2.4 1.2 1.2 0 1 0 0-2.4Z',
  },
  {
    name: 'YouTube',
    href: 'https://www.youtube.com/@ZFlow.Solutions',
    icon: 'M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8ZM9.5 15.5v-7l6.3 3.5-6.3 3.5Z',
  },
  {
    name: 'X',
    href: 'https://x.com/ZFlow_solutions',
    icon: 'M2 2h6.3l5.1 6.9L19.3 2h2.4l-7.2 8.4L22.8 22h-6.3l-5.6-7.6L4.4 22H2l7.8-9.1ZM5.5 3.8l11.9 16.4h2L7.4 3.8Z',
  },
  {
    name: 'TikTok',
    href: 'https://www.tiktok.com/@zflow.solutions',
    icon: 'M13 2h3.5A5.5 5.5 0 0 0 22 7.5V11a9 9 0 0 1-5.5-1.9v6.5a6.6 6.6 0 1 1-7.4-6.5v3.6a3.1 3.1 0 1 0 3.9 3Z',
  },
];

const f = useForm({ email: '', website: '' });
const sub = () => f.post(url('/newsletter'), { preserveScroll: true, onSuccess: () => f.reset() });
</script>
<template>
  <footer class="bg-brand-dark text-slate-300">
    <Container class="grid gap-3 py-7 sm:gap-8 sm:py-12 sm:grid-cols-2 lg:grid-cols-4">
      <div>
        <BrandLogo variant="dark" class="w-52 max-w-full" />
        <p class="mt-3 text-sm leading-relaxed">{{ t('footer.about') }}</p>
        <nav
          :aria-label="locale === 'ar' ? 'حسابات ZFlow على مواقع التواصل الاجتماعي' : 'ZFlow on social media'"
          class="mt-4 flex flex-wrap gap-1"
        >
          <a
            v-for="social in socialLinks"
            :key="social.name"
            :href="social.href"
            :aria-label="social.name"
            :title="social.name"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/5 text-slate-200 transition-colors hover:bg-white/10 hover:text-accent focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
          >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
              <path :d="social.icon" fill-rule="evenodd" />
            </svg>
          </a>
        </nav>
      </div>

      <nav :aria-label="t('footer.company_title')">
        <CompactGroup :title="t('footer.company_title')" class="text-sm font-bold uppercase tracking-wider text-white rtl:tracking-normal">
          <ul class="grid grid-cols-2 gap-x-3 sm:mt-4 sm:block sm:space-y-2 text-sm">
            <li v-for="l in navLinks" :key="l.key"><Link :href="url(l.path)" class="inline-flex min-h-11 items-center sm:min-h-0 transition hover:text-accent">{{ t('nav.' + l.key) }}</Link></li>
            <li><Link :href="url('/privacy')" class="inline-flex min-h-11 items-center sm:min-h-0 transition hover:text-accent">{{ t('privacy.title') }}</Link></li>
          </ul>
        </CompactGroup>
      </nav>

      <nav :aria-label="t('nav.services')">
        <CompactGroup :title="t('nav.services')" class="text-sm font-bold uppercase tracking-wider text-white rtl:tracking-normal">
          <ul class="grid grid-cols-2 gap-x-3 sm:mt-4 sm:block sm:space-y-2 text-sm">
            <li v-for="item in serviceFamilies" :key="item.key">
              <Link :href="url(item.path)" class="inline-flex min-h-11 items-center sm:min-h-0 hover:text-accent-300 hover:underline">{{ t('families.' + item.key) }}</Link>
            </li>
          </ul>
        </CompactGroup>
      </nav>

      <form @submit.prevent="sub">
        <label class="text-sm font-bold uppercase tracking-wider text-white rtl:tracking-normal" for="nl">{{ t('footer.newsletter_title') }}</label>
        <p class="mt-1 text-sm text-slate-300">{{ t('footer.newsletter_desc') }}</p>
        <CollectionNotice purpose="interest" />
        <div class="mt-4 flex flex-col gap-2 min-[410px]:flex-row lg:flex-col">
          <input id="nl" :aria-invalid="!!f.errors.email" aria-describedby="nl-error" v-model="f.email" type="email" required dir="ltr" class="min-h-11 min-w-0 w-full rounded-lg border border-white/15 bg-white/10 px-3 py-2 text-white placeholder:text-slate-400 focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/40" :placeholder="t('footer.newsletter_placeholder')">
          <button class="btn btn-accent btn-sm shrink-0" :disabled="f.processing">{{ t('footer.subscribe') }}</button>
        </div>
        <input v-model="f.website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <p v-if="f.recentlySuccessful" role="status" class="text-sm text-green-300">{{ t('footer.newsletter_ok') }}</p>
        <span id="nl-error" role="alert" class="text-sm text-red-300">{{ f.errors.email }}</span>
      </form>
    </Container>
    <p class="border-t border-white/10 py-4 text-center text-xs">© {{ new Date().getFullYear() }} ZFlow Solutions. {{ t('footer.rights') }}</p>
  </footer>
</template>
