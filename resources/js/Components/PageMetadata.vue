<script setup>
import { computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import { useI18n } from '../composables/useI18n';

const { page, locale } = useI18n();
const seo = computed(() => page.props.seo);
const alternate = lang => {
  const path = page.url.split(/[?#]/)[0].replace(/[/]+$/, '').replace(/^\/(en|ar)/, '/' + lang);
  return window.location.origin + path + (seo.value?.suffix || '');
};
const schema = computed(() => JSON.stringify(seo.value?.schema)?.replace(/</g, '\\u003c'));
</script>

<template>
  <Head>
    <link head-key="canonical" rel="canonical" :href="alternate(locale)">
    <link head-key="en" rel="alternate" hreflang="en" :href="alternate('en')">
    <link head-key="ar" rel="alternate" hreflang="ar" :href="alternate('ar')">
    <link head-key="default" rel="alternate" hreflang="x-default" :href="alternate('en')">
    <meta head-key="locale" property="og:locale" :content="locale === 'ar' ? 'ar_AR' : 'en_US'">
    <template v-if="seo">
      <title>{{ seo.title }}</title>
      <meta head-key="description" name="description" :content="seo.description">
      <meta head-key="robots" name="robots" :content="seo.robots">
      <meta head-key="og:title" property="og:title" :content="seo.title">
      <meta head-key="og:description" property="og:description" :content="seo.description">
      <meta head-key="og:url" property="og:url" :content="alternate(locale)">
      <component :is="'script'" v-if="schema" head-key="project" type="application/ld+json">{{ schema }}</component>
    </template>
  </Head>
</template>
