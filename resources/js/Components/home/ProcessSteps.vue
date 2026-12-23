<script setup>
import { ref } from 'vue';
import Section from '../layout/Section.vue';
import SectionHeading from '../layout/SectionHeading.vue';
import { useI18n } from '../../composables/useI18n';

const { t } = useI18n();
const active = ref(0);
</script>

<template>
  <Section id="process" bg="white" class="scroll-mt-20">
    <SectionHeading :title="t('process.title')" :subtitle="t('process.subtitle')" center />
    <ol class="mt-9 grid grid-cols-2 gap-x-3 gap-y-7 sm:grid-cols-3 sm:gap-x-6 sm:gap-y-9 lg:mt-12">
      <li v-for="(step, i) in t('process.steps')" :key="step.title"
        @pointerenter="$event.pointerType === 'mouse' && (active = i)">
        <button type="button" class="stage relative h-full w-full rounded-lg border border-line px-2 pb-4 pt-6 text-sm font-bold text-heading sm:pb-5 sm:pt-8 sm:text-lg"
          :aria-pressed="active === i" :aria-describedby="'stage-' + i"
          @focus="active = i" @click="active = i">
          <span class="number absolute -top-4 start-1/2 grid size-8 -translate-x-1/2 place-items-center rounded-full border border-line bg-card text-sm rtl:translate-x-1/2 sm:size-10" aria-hidden="true">
            <bdi>0{{ i + 1 }}</bdi>
          </span>
          {{ step.title }}
          <span aria-hidden="true" class="sweep absolute inset-x-1 bottom-0 h-1 origin-left rounded-full bg-gradient-to-r from-accent-500 to-teal-300 rtl:origin-right" />
        </button>
      </li>
    </ol>
    <!-- All six descriptions size the same grid cell, including when translations wrap. -->
    <div class="mx-auto mt-6 grid max-w-2xl text-center text-body sm:text-lg" aria-live="polite" aria-atomic="true">
      <p v-for="(step, i) in t('process.steps')" :id="'stage-' + i" :key="step.title"
        class="col-start-1 row-start-1 leading-relaxed" :class="{ invisible: active !== i }">
        {{ step.desc }}
      </p>
    </div>
  </Section>
</template>

<style scoped>
.sweep { transform: scaleX(0); }
.stage[aria-pressed=true] { background: #122e66; color: white; border-color: #122e66; }
.stage[aria-pressed=true] .number { background: #65efdb; border-color: #65efdb; color: #081632; }
.stage[aria-pressed=true] .sweep { transform: scaleX(1); }
@media (prefers-reduced-motion: no-preference) {
  .stage, .number { transition: transform 280ms ease-out, background-color 220ms, border-color 220ms, color 220ms; }
  .stage[aria-pressed=true] { transform: translateY(-4px); }
  .stage[aria-pressed=true] .number { transform: scale(1.08); }
  .sweep { transition: transform 360ms var(--ease-out-soft); }
}
</style>
