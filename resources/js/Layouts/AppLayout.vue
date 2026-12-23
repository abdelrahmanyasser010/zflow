<script setup>
import { watchEffect } from 'vue';
import PageMetadata from '../Components/PageMetadata.vue';
import Navbar from '../Components/Navbar.vue';
import Footer from '../Components/Footer.vue';
import WhatsAppButton from '../Components/WhatsAppButton.vue';
import BookingModal from '../Components/booking/BookingModal.vue';
import { useI18n } from '../composables/useI18n';
const { t, locale, dir } = useI18n();
// keeps <html> in sync during client-side language switches
watchEffect(() => { document.documentElement.lang = locale.value; document.documentElement.dir = dir.value; });
</script>
<template>
  <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:start-3 focus:top-3 focus:z-50 focus:rounded-md focus:bg-card focus:p-3 focus:shadow-lg focus:outline focus:outline-2 focus:outline-accent-400">{{ t('a11y.skip') }}</a>
  <PageMetadata />
  <Navbar />
  <main id="main"><slot /></main>
  <Footer />
  <WhatsAppButton />
  <BookingModal />
</template>
