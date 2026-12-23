<script setup>
import CollectionNotice from '../CollectionNotice.vue';
import { useI18n } from '../../composables/useI18n';

// Step 3 — customer details + request summary. The parent (BookingModal)
// owns the Inertia form object; this component mutates it directly.
defineProps({
  form: { type: Object, required: true },
  serviceKey: { type: String, required: true },
  serviceDuration: { type: Number, default: null },
  dateLabel: { type: String, required: true },
  timeLabel: { type: String, required: true },
  requestError: { type: String, default: '' },
  localErrors: { type: Object, required: true },
});
const emit = defineEmits(['back', 'submit', 'change-time']);
const { t } = useI18n();
const employeeOptions = ['1-10', '11-50', '51-200', '200+'];
</script>

<template>
  <div class="space-y-5">
    <!-- Request summary -->
    <div class="rounded-xl border border-line bg-elevated/50 p-4">
      <p class="text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal">{{ t('booking.summary_heading') }}</p>
      <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm">
        <span class="font-semibold text-heading">{{ t(`booking.services.${serviceKey}.title`) }}</span>
        <span v-if="serviceDuration" class="text-muted">{{ t('booking.duration').replace(':minutes', serviceDuration) }}</span>
        <span class="text-body">·</span>
        <span class="text-body">{{ dateLabel }}</span>
        <span class="text-body" dir="ltr">{{ timeLabel }}</span>
        <button type="button" class="ms-auto font-semibold text-brand underline dark:text-brand-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400" @click="emit('change-time')">
          {{ t('booking.change_time') }}
        </button>
      </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
      <label class="block">
        <span class="text-sm font-semibold text-heading">{{ t('booking.name') }} <span class="text-red-600 dark:text-red-400" aria-hidden="true">*</span></span>
        <input v-model="form.name" class="field mt-1" :placeholder="t('booking.name_ph')" autocomplete="name" required :aria-invalid="!!(localErrors.name || form.errors.name)" aria-describedby="bk-name-error">
        <span v-if="localErrors.name || form.errors.name" id="bk-name-error" class="text-sm text-red-600 dark:text-red-400" role="alert">{{ localErrors.name || form.errors.name }}</span>
      </label>
      <label class="block">
        <span class="text-sm font-semibold text-heading">{{ t('booking.email') }} <span class="text-red-600 dark:text-red-400" aria-hidden="true">*</span></span>
        <input v-model="form.email" type="email" dir="ltr" class="field mt-1" :placeholder="t('booking.email_ph')" autocomplete="email" required :aria-invalid="!!(localErrors.email || form.errors.email)" aria-describedby="bk-email-error">
        <span v-if="localErrors.email || form.errors.email" id="bk-email-error" class="text-sm text-red-600 dark:text-red-400" role="alert">{{ localErrors.email || form.errors.email }}</span>
      </label>
      <label class="block">
        <span class="text-sm font-semibold text-heading">{{ t('booking.phone') }} <span class="text-xs font-normal text-muted">({{ t('booking.optional') }})</span></span>
        <input v-model="form.phone" type="tel" dir="ltr" class="field mt-1" :placeholder="t('booking.phone_ph')" autocomplete="tel">
      </label>
      <label class="block">
        <span class="text-sm font-semibold text-heading">{{ t('booking.company') }} <span class="text-xs font-normal text-muted">({{ t('booking.optional') }})</span></span>
        <input v-model="form.company" class="field mt-1" :placeholder="t('booking.company_ph')" autocomplete="organization">
      </label>
      <label class="block sm:col-span-2">
        <span class="text-sm font-semibold text-heading">{{ t('booking.employees') }} <span class="text-xs font-normal text-muted">({{ t('booking.optional') }})</span></span>
        <select v-model="form.employees" class="field mt-1">
          <option value=""></option>
          <option v-for="o in employeeOptions" :key="o" :value="o">{{ t(`booking.employees_options.${o}`) }}</option>
        </select>
      </label>
      <label class="block sm:col-span-2">
        <span class="text-sm font-semibold text-heading">{{ t('booking.notes') }} <span class="text-xs font-normal text-muted">({{ t('booking.optional') }})</span></span>
        <textarea v-model="form.notes" rows="3" class="field mt-1" :placeholder="t('booking.notes_ph')"></textarea>
      </label>
    </div>

    <CollectionNotice purpose="booking" />
    <!-- Honeypot (mirrors the contact form) -->
    <p role="alert" tabindex="-1" v-if="requestError || form.errors.submission || form.errors.phone || form.errors.company || form.errors.employees || form.errors.notes" class="text-sm text-red-600 dark:text-red-400">{{ requestError || form.errors.submission || form.errors.phone || form.errors.company || form.errors.employees || form.errors.notes }}</p>
    <input v-model="form.website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
  </div>
</template>
