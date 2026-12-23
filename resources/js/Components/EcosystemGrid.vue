<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { useI18n } from '../composables/useI18n';
import { appKeys } from '../data/ecosystem';
import { productCategories } from '../data/products';

const props = defineProps({ limit: Number });
const { t, url } = useI18n();
const products = new Map(productCategories.flatMap(category => category.products.map(app => [app.key, app])));
const shown = computed(() => appKeys.slice(0, props.limit).map(key => products.get(key)));
</script>

<template>
  <ul class="grid gap-x-5 gap-y-8 min-[360px]:grid-cols-2 sm:gap-10 lg:grid-cols-3">
    <li v-for="app in shown" :key="app.key">
      <component :is="app.path ? Link : 'a'" :href="app.path ? url(app.path) : app.site"
        class="group flex h-full flex-col items-start gap-3 rounded-md sm:flex-row sm:gap-5">
        <img :src="app.icon" alt="" width="52" height="52" loading="lazy"
          class="size-11 shrink-0 object-contain motion-safe:transition-transform motion-safe:group-hover:-translate-y-1 motion-safe:group-focus-visible:-translate-y-1 sm:size-13" />
        <div>
          <h3 class="font-bold text-heading group-hover:underline group-focus-visible:underline sm:text-lg">
            <bdi>{{ t('ecosystem.apps.' + app.key + '.name') }}</bdi>
            <span class="inline-block text-brand-700 rtl:-scale-x-100 dark:text-accent-300" aria-hidden="true">{{ app.path ? '→' : '↗' }}</span>
          </h3>
          <p class="mt-1 text-sm leading-relaxed text-body sm:text-base">{{ t('ecosystem.apps.' + app.key + '.desc') }}</p>
        </div>
      </component>
    </li>
  </ul>
</template>
