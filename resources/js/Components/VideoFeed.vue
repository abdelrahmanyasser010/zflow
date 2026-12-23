<script setup>
import { ref, watch, nextTick, onBeforeUnmount } from 'vue';
import { useI18n } from '../composables/useI18n';
defineProps({ videos: { type: Array, default: () => [] } });
const { t } = useI18n();
const playing = ref(null);
const dialog = ref(null);
let trigger = null;

const open = (v, e) => { trigger = e.currentTarget; playing.value = v; };
const close = () => { playing.value = null; trigger?.focus(); };
const onKeydown = (e) => { if (e.key === 'Escape') close(); };

// Focus moves into the dialog on open and back to the thumbnail on close;
// Escape works regardless of where focus sits while the dialog is open.
watch(playing, async (v) => {
  if (v) {
    document.addEventListener('keydown', onKeydown);
    await nextTick();
    dialog.value?.focus();
  } else {
    document.removeEventListener('keydown', onKeydown);
  }
});
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>
<template>
  <p v-if="!videos.length" class="rounded-lg border border-line bg-card p-6 text-body">
    {{ t('videos.empty') }} <a href="https://www.youtube.com/@ZFlow.Solutions" class="font-semibold text-brand underline dark:text-brand-300 dark:hover:text-brand-200" target="_blank" rel="noopener">@ZFlow.Solutions</a>
  </p>
  <ul v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    <li v-for="v in videos" :key="v.video_id">
      <button class="group block w-full rounded-xl text-start transition duration-200 hover:-translate-y-1 hover:shadow-lift focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400" @click="open(v, $event)">
        <span class="relative block overflow-hidden rounded-xl">
          <img :src="v.thumbnail" :alt="v.title" loading="lazy" class="aspect-video w-full object-cover transition duration-500 group-hover:scale-105">
          <span class="absolute inset-0 grid place-items-center bg-black/20"><span class="rounded-full bg-accent px-4 py-2 font-bold text-brand-dark">▶ {{ t('videos.watch') }}</span></span>
        </span>
        <span class="mt-3 block font-semibold leading-snug">{{ v.title }}</span>
      </button>
    </li>
  </ul>

  <Teleport to="body">
    <div v-if="playing" class="fixed inset-0 z-50 grid place-items-center bg-black/80 p-4" role="dialog" aria-modal="true" :aria-label="playing.title" @click.self="close">
      <div ref="dialog" tabindex="-1" class="w-full max-w-3xl outline-none">
        <button class="mb-2 block ms-auto text-white" @click="close" :aria-label="t('videos.close')">✕</button>
        <iframe class="aspect-video w-full rounded-lg" :src="`https://www.youtube-nocookie.com/embed/${playing.video_id}?autoplay=1`" :title="playing.title" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
      </div>
    </div>
  </Teleport>
</template>
