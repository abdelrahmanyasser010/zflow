<script setup>
import { Link } from '@inertiajs/vue3';
import BrandLogo from './BrandLogo.vue';
import Container from './layout/Container.vue';
import LanguageSwitcher from './layout/LanguageSwitcher.vue';
import ThemeToggle from './layout/ThemeToggle.vue';
import MobileMenu from './layout/MobileMenu.vue';
import NavLink from './layout/NavLink.vue';
import NavDropdown from './layout/NavDropdown.vue';
import SolutionsMenu from './layout/SolutionsMenu.vue';
import { useI18n } from '../composables/useI18n';
import { openBooking } from '../booking';
import { aboutMenu } from '../data/navigation';

const { t, url, page } = useI18n();
// Prefix-aware active state, ignoring any hash fragment.
const isActive = (path) => {
  const current = page.url.split('?')[0].replace(/^\/(en|ar)/, '').split('#')[0].replace(/\/+$/, '');
  const target = path.split('#')[0].replace(/\/+$/, '');
  const normalizedCurrent = current.startsWith('/') ? current : '/' + current;
  const normalizedTarget = target.startsWith('/') ? target : '/' + target;
  return normalizedTarget === '/' ? normalizedCurrent === '/' : normalizedCurrent === normalizedTarget || normalizedCurrent.startsWith(normalizedTarget + '/');
};

// Unified Solutions menu covers /solutions, /services, /zoho and /zoho/*
const isSolutionsActive = () => {
  const current = page.url.replace(/^\/(en|ar)/, '').split('#')[0].replace(/\/+$/, '');
  return current === '/solutions' || current === '/services' || current === '/zoho' || current.startsWith('/zoho/');
};
</script>

<template>
  <header class="sticky top-0 z-40">
    <div class="mx-auto w-full max-w-6xl px-2 pt-1 sm:px-4 sm:pt-3">
      <!-- Floating bar: 1px gradient edge wrapping a translucent dark surface. -->
      <nav :aria-label="t('nav.menu')" class="relative rounded-2xl bg-gradient-to-r from-brand-500/50 via-white/10 to-accent-500/50 p-px shadow-xl shadow-brand-950/40">
        <div class="rounded-[15px] bg-brand-dark/85 backdrop-blur-xl">
          <Container class="flex h-[52px] items-center justify-between gap-1 max-sm:px-2 sm:h-14 sm:gap-2">
            <BrandLogo variant="dark" class="w-48 min-w-0 sm:w-52 xl:w-44" />

            <ul class="hidden h-full items-stretch whitespace-nowrap xl:flex">
              <NavLink :to="''" :active="isActive('')">{{ t('nav.home') }}</NavLink>

              <NavDropdown :label="t('nav.about')" to="/about" :active="isActive('/about')">
                <ul class="w-64">
                  <li v-for="item in aboutMenu" :key="item.key">
                    <Link
                      :href="url(item.path)"
                      class="block rounded-lg px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-accent-400"
                    >{{ t('nav.menus.about.' + item.key) }}</Link>
                  </li>
                </ul>
              </NavDropdown>

              <NavDropdown :label="t('nav.solutions')" to="/solutions" :active="isSolutionsActive()" mode="mega" themed>
                <SolutionsMenu />
              </NavDropdown>

              <NavLink to="/portfolio" :active="isActive('/portfolio')">{{ t('nav.portfolio') }}</NavLink>
              <NavLink to="/resources" :active="isActive('/resources')">{{ t('nav.resources') }}</NavLink>
              <NavLink to="/contact" :active="isActive('/contact')">{{ t('nav.contact') }}</NavLink>
            </ul>

            <div class="flex shrink-0 items-center gap-1 sm:gap-2">
              <ThemeToggle />
              <LanguageSwitcher />
              <button type="button" class="btn btn-sm rounded-full bg-accent-500 text-brand-950 shadow-lg shadow-accent-500/20 hover:bg-accent-400 focus-visible:outline-accent-400 hidden sm:inline-flex" @click="openBooking">{{ t('nav.cta') }}</button>
              <MobileMenu />
            </div>
          </Container>
        </div>
      </nav>
    </div>
  </header>
</template>
