<script setup>
import FamilyGrid from '../Components/services/FamilyGrid.vue';
import { Link } from '@inertiajs/vue3';
import NeedsGuide from '../Components/home/NeedsGuide.vue';
import ConnectedFlow from '../Components/home/ConnectedFlow.vue';
import Hero from '../Components/home/Hero.vue';
import ProcessSteps from '../Components/home/ProcessSteps.vue';
import WhyZflow from '../Components/home/WhyZflow.vue';
import CtaBanner from '../Components/CtaBanner.vue';
import EcosystemGrid from '../Components/EcosystemGrid.vue';
import VideoFeed from '../Components/VideoFeed.vue';
import Section from '../Components/layout/Section.vue';
import SectionHeading from '../Components/layout/SectionHeading.vue';
import { useI18n } from '../composables/useI18n';
defineProps({ videos: Array });
const { t, url } = useI18n();
</script>
<template>
  <Hero />
  <Section bg="white" aria-labelledby="company-statement">
    <div class="company grid items-center gap-5 md:grid-cols-[1.28fr_1fr] md:gap-[5%]">
      <div>
        <p v-reveal class="flex items-center gap-3 text-sm font-bold text-link rtl:text-base">
          <svg aria-hidden="true" class="h-5 w-16 rtl:-scale-x-100" viewBox="0 0 64 20" fill="none">
            <path d="M2 15H18C31 15 30 5 43 5H62" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" pathLength="1" />
          </svg>
          {{ t('discovery.who') }}
        </p>
        <h2 id="company-statement" v-reveal="50" class="mt-3 text-balance font-bold text-heading sm:mt-5">
          {{ t('discovery.statement') }} <span>{{ t('discovery.emphasis') }}</span>
        </h2>
      </div>
      <div>
        <p v-reveal="120" class="text-pretty leading-relaxed text-body lg:text-lg lg:leading-relaxed">{{ t('discovery.intro') }}</p>
        <div v-reveal="190" class="mt-3 sm:mt-4">
          <Link :href="url('/about')" class="group inline-flex min-h-11 items-center gap-3 font-bold text-link">
            {{ t('discovery.about') }}
            <svg aria-hidden="true" class="size-5 rtl:-scale-x-100" viewBox="0 0 24 24" fill="none">
              <path d="M3 12H21M14 5L21 12L14 19" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </Link>
        </div>
      </div>
    </div>
  </Section>
  <Section id="expertise" class="scroll-mt-20 max-sm:py-6">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 sm:mb-8">
      <SectionHeading :title="t('families.title')" />
      <Link :href="url('/services')" class="inline-flex min-h-11 items-center gap-2 font-bold text-brand-700 hover:underline dark:text-accent-300">{{ t('services.all') }} <span aria-hidden="true" class="inline-block rtl:rotate-180">→</span></Link>
    </div>
    <FamilyGrid home />
  </Section>
  <NeedsGuide />
  <Section id="connected" bg="white" class="max-sm:py-6">
    <SectionHeading :title="t('discovery.together')" />
    <ConnectedFlow />
    <div class="mb-5 flex flex-wrap items-center justify-between gap-2 sm:mb-9">
      <h3 class="text-xl font-bold text-heading">{{ t('ecosystem.title') }}</h3>
      <Link :href="url('/zoho')" class="btn btn-primary gap-3 rounded-full">
        {{ t('discovery.products') }} <span aria-hidden="true" class="rtl:rotate-180">→</span>
      </Link>
    </div>
    <EcosystemGrid :limit="6" />
  </Section>
  <WhyZflow />
  <ProcessSteps />
  <Section v-if="videos?.length">
    <SectionHeading v-reveal :title="t('videos.title')" class="mb-8" />
    <VideoFeed :videos="videos" />
    <Link :href="url('/resources')" class="btn btn-outline mt-8">{{ t('videos.all') }}</Link>
  </Section>
  <CtaBanner />
</template>

<style scoped>
.company h2 { font-size: clamp(1.8rem, 7.8vw, 2.875rem); line-height: 1.13; }
.company h2:lang(en) { letter-spacing: -.045em; }
.company h2:lang(ar) { line-height: 1.36; }
.company h2 span { color: #007674; }
.dark .company h2 span { color: #48e4c3; }
.company a { position: relative; }
.company a::after {
  content: "";
  position: absolute;
  inset: auto 0 2px;
  height: 2px;
  background: currentColor;
  transform-origin: left;
  transform: scaleX(.24);
}
.company a:lang(ar)::after { transform-origin: right; }
.company a:is(:hover, :focus-visible)::after { transform: scaleX(1); }
@media (min-width: 768px) {
  .company h2 { font-size: clamp(2.125rem, 4.45vw, 3.5rem); }
}
@media (prefers-reduced-motion: no-preference) {
  .company p.entered path { stroke-dasharray: 1; animation: draw-flow 680ms var(--ease-out-soft) backwards; }
  @keyframes draw-flow { from { stroke-dashoffset: 1; } }
  .company a::after, .company a svg { transition: transform .3s var(--ease-out-soft); }
  .company a:is(:hover, :focus-visible) svg { transform: translateX(4px); }
  .company a:lang(ar):is(:hover, :focus-visible) svg { transform: translateX(-4px) scaleX(-1); }
}
</style>
