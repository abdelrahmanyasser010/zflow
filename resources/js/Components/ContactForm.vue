<script setup>
import CollectionNotice from './CollectionNotice.vue';
import { computed, nextTick } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from '../composables/useI18n';
import { serviceKeys, softwareKeys, itServiceKeys } from '../data/services';
const { t, url, waLink, page } = useI18n();
const form = useForm({ type: 'inquiry', name: '', email: '', phone: '', company: '', service: '', message: '', website: '' });
const submit = () => form.post(url('/contact'), {
  preserveScroll: true,
  onSuccess: () => form.reset(),
  onError: () => nextTick(() => document.querySelector('#book [aria-invalid="true"]')?.focus()),
});
const whatsappUrl = computed(() => waLink(`${t('whatsapp.message')}\n${form.name} ${form.company}\n${form.message}`));
const viaWhatsApp = () => {
  if (whatsappUrl.value) {
    window.open(whatsappUrl.value, '_blank', 'noopener,noreferrer');
  }
};
</script>
<template>
  <form id="book" class="card space-y-4" @submit.prevent="submit" novalidate>
    <h2 class="text-lg font-bold text-heading">{{ t('contact.type_inquiry') }}</h2>
    <div class="grid gap-4 sm:grid-cols-2">
      <label class="block"><span class="text-sm font-semibold">{{ t('contact.name') }}</span><input id="cf-name" v-model="form.name" class="field" required autocomplete="name" :aria-invalid="!!form.errors.name" aria-describedby="cf-name-error"><span id="cf-name-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.name }}</span></label>
      <label class="block"><span class="text-sm font-semibold">{{ t('contact.email') }}</span><input id="cf-email" v-model="form.email" type="email" class="field" required autocomplete="email" dir="ltr" :aria-invalid="!!form.errors.email" aria-describedby="cf-email-error"><span id="cf-email-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.email }}</span></label>
      <label class="block"><span class="text-sm font-semibold">{{ t('contact.phone') }}</span><input :aria-invalid="!!form.errors.phone" aria-describedby="cf-phone-error" v-model="form.phone" type="tel" class="field" dir="ltr" autocomplete="tel"><span id="cf-phone-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.phone }}</span></label>
      <label class="block"><span class="text-sm font-semibold">{{ t('contact.company') }}</span><input :aria-invalid="!!form.errors.company" aria-describedby="cf-company-error" v-model="form.company" class="field" autocomplete="organization"><span id="cf-company-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.company }}</span></label>
    </div>
    <label class="block"><span class="text-sm font-semibold">{{ t('contact.service') }}</span>
      <select :aria-invalid="!!form.errors.service" aria-describedby="cf-service-error" v-model="form.service" class="field">
        <option value=""></option>
        <optgroup :label="t('families.title')">
          <option value="ai-automation">{{ t('families.ai') }}</option>
          <option value="mobile-development">{{ t('families.mobile') }}</option>
          <option value="analytics-bi">{{ t('families.data') }}</option>
          <option value="it-cloud">{{ t('families.it') }}</option>
        </optgroup>
        <optgroup :label="t('nav.services_menu.zoho_erp')">
          <option v-for="s in serviceKeys" :key="s" :value="s">{{ t(`services.items.${s}.title`) }}</option>
        </optgroup>
        <optgroup :label="t('nav.services_menu.software_web')">
          <option v-for="s in softwareKeys" :key="s" :value="s">{{ t(`swdev.items.${s}.title`) }}</option>
        </optgroup>
        <optgroup :label="t('nav.services_menu.it')">
          <option v-for="s in itServiceKeys" :key="s" :value="s">{{ t(`itservices.items.${s}.title`) }}</option>
        </optgroup>
      </select><span id="cf-service-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.service }}</span></label>
    <label class="block"><span class="text-sm font-semibold">{{ t('contact.message') }}</span><textarea :aria-invalid="!!form.errors.message" aria-describedby="cf-message-error" v-model="form.message" rows="4" class="field"></textarea><span id="cf-message-error" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.message }}</span></label>
    <p v-if="form.errors.submission" role="alert" class="text-sm text-red-600 dark:text-red-400">{{ form.errors.submission }}</p>
    <CollectionNotice purpose="contact" />
    <input v-model="form.website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
    <div class="flex flex-wrap gap-3">
      <button class="btn btn-primary" :disabled="form.processing">{{ t('contact.submit_inquiry') }}</button>
      <button v-if="whatsappUrl" type="button" class="btn btn-whatsapp-outline" @click="viaWhatsApp">{{ t('contact.via_whatsapp') }}</button>
    </div>
    <p v-if="form.recentlySuccessful && page.props.flash.success" class="rounded-lg border border-green-200 bg-green-50 p-3 text-green-800 dark:border-green-500/30 dark:bg-green-500/15 dark:text-green-300" role="status">{{ page.props.flash.success }}</p>
  </form>
</template>
