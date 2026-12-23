<script setup>
import { Link } from '@inertiajs/vue3';
import Section from '../Components/layout/Section.vue';
import { useI18n } from '../composables/useI18n';

defineProps({ policy: { type: Object, required: true } });
const { t, url } = useI18n();
</script>

<template>
  <Section>
    <article class="mx-auto max-w-3xl">
      <h1 class="text-3xl font-extrabold text-heading sm:text-4xl">{{ policy.title }}</h1>
      <p class="mt-4 text-body">{{ policy.summary }}</p>
      <section v-for="item in policy.sections" :key="item.title" class="mt-8">
        <h2 class="text-xl font-bold text-heading">{{ item.title }}</h2>
        <p class="mt-2 leading-relaxed text-body">{{ item.body }}</p>
      </section>
      <Link :href="url('/contact')" class="btn btn-outline mt-6">{{ t('nav.contact') }}</Link>
    </article>
  </Section>
</template>
