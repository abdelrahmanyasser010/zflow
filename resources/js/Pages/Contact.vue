<script setup>
import ContactForm from '../Components/ContactForm.vue';
import Section from '../Components/layout/Section.vue';
import SectionHeading from '../Components/layout/SectionHeading.vue';
import { useI18n } from '../composables/useI18n';
import { openBooking } from '../booking';
const { t, waLink } = useI18n();
const whatsappUrl = waLink();
</script>
<template>
  <Section>
    <div class="grid gap-10 lg:grid-cols-5">
      <div class="lg:col-span-2">
        <SectionHeading as="h1" :title="t('contact.title')" :subtitle="t('contact.subtitle')" />
        <div class="mt-6 flex flex-wrap gap-3">
          <button type="button" class="btn btn-primary" @click="openBooking">{{ t('nav.cta') }}</button>
          <a v-if="whatsappUrl" :href="whatsappUrl" target="_blank" rel="noopener" class="btn btn-whatsapp">{{ t('contact.via_whatsapp') }}</a>
        </div>
      </div>
      <div class="lg:col-span-3"><ContactForm /></div>
    </div>
  </Section>
</template>
