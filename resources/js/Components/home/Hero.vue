<script setup>
import { useI18n } from '../../composables/useI18n';
import ServiceHero from '../services/ServiceHero.vue';

const { t } = useI18n();
</script>

<template>
  <ServiceHero :title="t('hero.title')" :description="t('hero.subtitle')" />
</template>
