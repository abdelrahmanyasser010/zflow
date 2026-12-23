<script setup>
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import ProjectCover from './ProjectCover.vue';

defineProps({ projects: Array, heading: { type: String, default: 'h2' } });
const { t, url } = useI18n();
</script>

<template>
  <ul class="work-grid grid gap-y-10 sm:grid-cols-2 sm:gap-x-8 lg:gap-y-14">
    <li v-for="(item, i) in projects" :key="item.slug" v-reveal="i % 2 * 70"
      :class="{ lead: projects.length % 2 ? i === 0 : projects.length >= 4 && i % 3 === 0 }" class="min-w-0">
      <Link :href="url('/portfolio/' + item.slug)" class="work-link group flex h-full flex-col gap-4">
        <ProjectCover v-if="item.cover" :image="item.cover" :priority="heading === 'h2' && i === 0" />
        <component :is="heading" v-else class="title-plate text-balance text-2xl font-bold leading-snug sm:text-3xl">
          <bdi>{{ item.name }}</bdi>
        </component>
        <div class="work-text flex grow flex-col items-start">
          <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm font-semibold text-body">
            <bdi class="text-link">{{ item.industry }}</bdi><span aria-hidden="true">·</span><bdi>{{ item.platform }}</bdi>
          </p>
          <component :is="heading" v-if="item.cover" class="mt-2 text-balance text-2xl font-bold leading-snug text-heading"><bdi>{{ item.name }}</bdi></component>
          <p class="mt-2 max-w-prose leading-relaxed text-body">{{ item.summary }}</p>
          <span class="mt-auto inline-flex min-h-11 items-center gap-2 pt-2 text-sm font-bold text-link group-hover:underline">
            {{ t('portfolio.view') }}
            <svg aria-hidden="true" class="motion-arrow h-5 w-5 shrink-0 rtl:rotate-180" viewBox="0 0 24 24" fill="none">
              <path d="M5 12h14m-7-7 7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </span>
        </div>
      </Link>
    </li>
  </ul>
</template>

<style scoped>
.title-plate {
  display: flex;
  align-items: end;
  padding: clamp(1.25rem, 3vw, 2.5rem);
  min-height: 9rem;
  background: rgb(var(--c-elevated));
  color: rgb(var(--c-heading));
  border-radius: .8rem;
}
li:nth-child(3n+1) .title-plate { background: rgb(var(--c-ink)); color: white; }
li:nth-child(3n) .title-plate { background: rgb(var(--c-selected)); color: rgb(var(--c-link)); }
@media (min-width: 768px) {
  .lead { grid-column: 1/-1; }
  .lead .work-link { display: grid; grid-template-columns: minmax(0,1.55fr) minmax(0,1fr); gap: 5%; align-items: center; }
  .lead:nth-child(even) .work-text { grid-area: 1/1; }
  .lead:nth-child(even) .work-link { grid-template-columns: minmax(0,1fr) minmax(0,1.55fr); }
  .lead :is(h2,h3) { font-size: clamp(1.85rem, 3vw, 2.6rem); }
  .lead .title-plate { min-height: 14rem; }
}
</style>
