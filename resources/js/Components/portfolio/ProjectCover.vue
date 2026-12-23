<script setup>
defineProps({ image: { type: Object, required: true }, priority: Boolean });
</script>

<template>
  <span class="work-art" :class="'frame-' + image.frame">
    <img :src="image.src" :alt="image.alt" :width="image.width" :height="image.height"
      :srcset="image.srcset" sizes="(max-width: 639px) 92vw, (max-width: 1200px) 50vw, 680px"
      :loading="priority ? 'eager' : 'lazy'" :fetchpriority="priority ? 'high' : 'auto'" decoding="async" />
  </span>
</template>

<style scoped>
.work-art {
  display: grid;
  place-items: center;
  container-type: size;
  width: 100%;
  aspect-ratio: 16/10;
  overflow: hidden;
  border-radius: .8rem;
  background: rgb(var(--c-elevated));
}
.work-art img {
  display: block;
  width: auto;
  height: auto;
  max-width: 92cqw;
  max-height: 89cqh;
  border-radius: .4rem;
}
.frame-web img, .frame-desktop img {
  border: 3px solid rgb(var(--c-ink));
  border-top-width: clamp(6px, 2cqw, 14px);
  box-shadow: 0 6px 18px rgb(var(--c-shadow) / .12);
}
.frame-desktop img { border-bottom-width: 10px; }
.frame-phone img { border: clamp(3px, .85cqw, 6px) solid rgb(var(--c-ink)); border-radius: 5cqh; }
.frame-art img { max-width: 100cqw; max-height: 100cqh; border-radius: 0; }
@media (prefers-reduced-motion: no-preference) {
  .work-art img { transition: transform .48s var(--ease-out-soft); }
  .group:is(:hover,:focus-visible) .work-art img { transform: scale(1.018); }
}
</style>
