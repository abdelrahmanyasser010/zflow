<script setup>
import { computed, ref, useId } from 'vue';
import ProjectCover from './ProjectCover.vue';
import { useI18n } from '../../composables/useI18n';

const props = defineProps({ images: { type: Array, required: true } });
const { t, dir } = useI18n();
const index = ref(0);
const dialog = ref(null);
const title = useId();
const current = computed(() => props.images[index.value]);

function change(step) {
  index.value = (index.value + step + props.images.length) % props.images.length;
}
</script>

<template>
  <section :aria-label="t('portfolio.gallery')" class="min-w-0"
    :class="{ handsets: images.every(image => image.frame === 'phone') }">
    <button type="button" class="group relative block w-full" aria-haspopup="dialog" @click="dialog.showModal()">
      <ProjectCover :key="current.src" :image="current" priority />
      <span class="absolute bottom-3 end-3 grid size-11 place-items-center rounded-full bg-brand-dark text-xl text-white">
        <span aria-hidden="true">⤢</span><span class="sr-only">{{ t('portfolio.enlarge') }}</span>
      </span>
    </button>
    <div v-if="images.length > 1" class="mt-3 flex flex-wrap gap-3">
      <button v-for="(image, i) in images" :key="image.src" :aria-pressed="i === index" type="button"
        class="grid h-20 w-20 place-items-center rounded-md border-2 bg-elevated p-1"
        :class="i === index ? 'border-brand-700 dark:border-teal-300' : 'border-transparent'" @click="index = i">
        <img :alt="image.alt" :src="image.src" :srcset="image.srcset" sizes="80px"
          :width="image.width" :height="image.height" loading="lazy" class="h-16 w-full object-contain" />
      </button>
    </div>
    <p aria-live="polite" class="mt-3 text-sm text-body">{{ current.alt }}</p>
    <dialog ref="dialog" :aria-labelledby="title" class="m-auto max-h-[94dvh] w-fit max-w-[96vw] rounded-xl bg-card p-3 text-heading backdrop:bg-black/80"
      @keydown.left.prevent="change(dir === 'rtl' ? 1 : -1)" @keydown.right.prevent="change(dir === 'rtl' ? -1 : 1)">
      <div class="mb-2 flex items-center justify-between gap-5">
        <p :id="title" aria-live="polite">{{ current.alt }}</p>
        <button type="button" autofocus class="min-h-11 px-3 font-semibold text-link" @click="dialog.close()">{{ t('portfolio.close') }}</button>
      </div>
      <img :key="current.src" :src="current.src" :alt="current.alt" :width="current.width" :height="current.height"
        loading="lazy" class="mx-auto h-auto max-h-[70dvh] w-auto max-w-full object-contain" />
      <div v-if="images.length > 1" class="mt-2 flex items-center justify-between gap-3">
        <button type="button" class="min-h-11 px-2 text-link" @click="change(-1)">{{ t('portfolio.previous') }}</button>
        <bdi>{{ index + 1 }} / {{ images.length }}</bdi>
        <button type="button" class="min-h-11 px-2 text-link" @click="change(1)">{{ t('portfolio.next') }}</button>
      </div>
    </dialog>
  </section>
</template>

<style scoped>
/* Reserve the same space between slides, even when the screenshots differ in height. */
.handsets .work-art {
  aspect-ratio: 1;
  max-height: min(58svh, 34rem);
}
.handsets .work-art :deep(img) { max-height: 94cqh; }
@media (max-width: 639px) {
  .handsets .work-art { aspect-ratio: 9/10; }
}
@media (prefers-reduced-motion: no-preference) {
  .work-art, dialog[open] img { animation: print-in 300ms var(--ease-out-soft); }
  @keyframes print-in { from { clip-path: inset(0 0 7%); transform: translateY(4px); } }
}
</style>
