<script setup>
import ServiceJourney from '../Components/services/ServiceJourney.vue';
import ServiceHero from '../Components/services/ServiceHero.vue';
import Section from '../Components/layout/Section.vue';
import ProjectGrid from '../Components/portfolio/ProjectGrid.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import { useI18n } from '../composables/useI18n';
defineProps({ family: String, content: Object, examples: Array });
const { t } = useI18n();
</script>
<template>
  <ServiceHero :family="family" :title="content.title" :description="content.description" />
  <Section>
    <h2 class="mb-8 text-3xl font-extrabold text-heading">{{ t('families.capabilities') }}</h2>
    <ul class="grid gap-x-8 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
      <li v-for="([title, text], i) in content.items" :key="title" class="border-t border-line pt-4">
        <span aria-hidden="true" class="font-bold text-cyan-800 dark:text-accent-300">0{{ i + 1 }}</span>
        <h3 class="mt-3 text-xl font-bold text-heading">{{ title }}</h3>
        <p class="mt-2 leading-7 text-body">{{ text }}</p>
      </li>
    </ul>
  </Section>
  <Section bg="tint">
    <div class="grid items-start gap-5 sm:gap-9 lg:grid-cols-2">
      <div class="min-w-0">
        <ServiceJourney :family="family" />
        <h2 class="mt-5 text-lg font-bold text-heading">{{ t('families.use') }}</h2>
        <p class="mt-2 leading-7 text-body">{{ content.example }}</p>
      </div>
      <div>
        <h2 class="text-2xl font-bold text-heading">{{ t('families.approach') }}</h2>
        <ol class="mt-4 list-decimal space-y-4 ps-6 leading-7 text-body marker:font-bold marker:text-cyan-800 dark:marker:text-accent-300">
          <li v-for="step in content.steps" :key="step" class="ps-2">{{ step }}</li>
        </ol>
      </div>
    </div>
  </Section>
  <Section v-if="examples.length" class="portfolio">
    <h2 class="mb-7 text-3xl font-extrabold text-heading">{{ t('families.project') }}</h2>
    <ProjectGrid :projects="examples" heading="h3" />
  </Section>
  <CtaBanner />
</template>
