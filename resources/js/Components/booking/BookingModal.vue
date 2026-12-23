<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount, nextTick } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { useI18n } from '../../composables/useI18n';
import StepService from './StepService.vue';
import StepSchedule from './StepSchedule.vue';
import StepDetails from './StepDetails.vue';
import {
  buildBookingDays,
  formatCalendarDate,
  isDateInWindow,
  normalizeAvailabilityResponse,
  slotsForDate,
} from '../../bookingAvailability';

/*
|--------------------------------------------------------------------------
| Multi-step consultation booking modal
|--------------------------------------------------------------------------
| Opened by any "Book a Consultation" CTA via the `zflow:book` window event
| (see resources/js/booking.js). State lives here, so Back navigation always
| preserves the user's choices. Slots come from the backend availability
| endpoint — this is a scheduling-REQUEST system: submissions are stored as
| PENDING and nothing is claimed "confirmed" until the team responds.
*/
const { t, locale, page } = useI18n();
const config = computed(() => page.props.booking);

const open = ref(false);
const step = ref(0);           // 0 service · 1 schedule · 2 details · 3 success
const serviceKey = ref('');
const date = ref('');
const time = ref('');
const pageStart = ref(0);
const availability = ref(null);
const days = computed(() => {
  if (!availability.value) return [];
  return buildBookingDays(availability.value, config.value?.hours ?? {}, locale.value).days;
});
const loadingSlots = ref(false);
const loadError = ref(false);
const localErrors = ref({});
const scheduleError = ref('');  // symbolic server code: schedule_invalid | slot_taken
const requestError = ref('');

const form = useForm({ service: '', date: '', time: '', name: '', email: '', phone: '', company: '', employees: '', notes: '', website: '' });

const panel = ref(null);
const content = ref(null);
const focusStep = () => {
  if (!open.value) return;
  content.value?.scrollTo(0, 0);
  panel.value?.focus({ preventScroll: true });
};
const focusError = () => nextTick(() => {
  panel.value?.querySelector('[aria-invalid="true"], [role="alert"]')?.focus();
});
let trigger = null;

const stepLabels = computed(() => [t('booking.steps.service'), t('booking.steps.schedule'), t('booking.steps.details')]);
const selectedService = computed(() => (config.value?.services ?? []).find((s) => s.key === serviceKey.value));
const dateLabel = computed(() => date.value
  ? formatCalendarDate(date.value, locale.value)
  : '');
const serviceTitle = computed(() => serviceKey.value ? t(`booking.services.${serviceKey.value}.title`) : '');
const customerFirstName = computed(() => form.name.trim().split(/\s+/)[0] ?? '');
const successHeading = computed(() => t('booking.success_title').replace(':name', customerFirstName.value));

// ---- availability (server is the source of truth for bookable slots) ----
const loadAvailability = async () => {
  loadingSlots.value = true;
  loadError.value = false;
  try {
    const res = await fetch(`/${locale.value}/bookings/availability`, { headers: { Accept: 'application/json' } });
    if (!res.ok) throw new Error(String(res.status));
    availability.value = normalizeAvailabilityResponse(await res.json());
    pageStart.value = 0;
    if (date.value && !isDateInWindow(date.value, availability.value)) {
      date.value = '';
      time.value = '';
      form.date = '';
      form.time = '';
    } else if (date.value && !slotsForDate(availability.value, date.value).includes(time.value)) {
      time.value = '';
      form.time = '';
    }
  } catch {
    loadError.value = true;
  }
  loadingSlots.value = false;
};

// ---- flow ----
const pickService = (key) => {
  serviceKey.value = key;
  form.service = key;
  scheduleError.value = '';
  step.value = 1;
  if (!availability.value && !loadingSlots.value) loadAvailability();
};
const pickDate = (key) => {
  const day = days.value.find((item) => item.key === key);
  if (!day || day.closed) return;
  date.value = key;
  time.value = '';
  form.date = key;
  form.time = '';
  scheduleError.value = '';
};
const pickTime = (v) => {
  if (!availability.value || !date.value || !slotsForDate(availability.value, date.value).includes(v)) return;
  time.value = v;
  form.time = v;
  scheduleError.value = '';
};
const goSchedule = () => { scheduleError.value = ''; loadAvailability(); step.value = 1; };
const canContinue = computed(() => !!date.value && !!time.value);

const submit = () => {
  requestError.value = '';
  const e = {};
  if (!form.name.trim()) e.name = t('booking.errors.name');
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) e.email = t('booking.errors.email');
  localErrors.value = e;
  if (Object.keys(e).length) return focusError();

  form.post(`/${locale.value}/bookings`, {
    onSuccess: () => {
      // The request is stored as pending; the team must confirm it.
      scheduleError.value = '';
      step.value = 3;
    },
    onError: () => {
      // Validation errors (422) or slot conflicts (redirect with errors)
      const code = form.errors.schedule || form.errors.slot || '';
      if (code) {
        scheduleError.value = code;
        availability.value = null;
        loadAvailability();
        step.value = 1;
      }
      if (!code) focusError();
    },
    onHttpException: () => {
      requestError.value = t('booking.errors.generic');
      focusError();
    },
    onNetworkError: () => {
      requestError.value = t('booking.errors.generic');
      focusError();
    },
  });
};

// ---- open/close, focus management ----
const openDialog = () => {
  trigger = document.activeElement;
  open.value = true;
  nextTick(() => panel.value?.focus());
};
const closeDialog = () => {
  open.value = false;
  trigger?.focus?.();
  trigger = null;
  // Fresh start for the next visitor interaction after a completed booking.
  if (step.value === 3) {
    step.value = 0;
    serviceKey.value = date.value = time.value = '';
    pageStart.value = 0;
    localErrors.value = {};
    scheduleError.value = '';
    form.reset();
  }
};

const onKeydown = (e) => {
  if (e.key === 'Escape') { e.stopPropagation(); closeDialog(); return; }
  if (e.key !== 'Tab') return;
  // Simple focus trap: keep Tab cycling inside the panel.
  const focusables = panel.value
    ? [...panel.value.querySelectorAll('button:not([disabled]), input:not([tabindex="-1"]), select, textarea, [href], [tabindex]:not([tabindex="-1"])')].filter((el) => el.offsetParent !== null)
    : [];
  if (!focusables.length) return;
  const first = focusables[0];
  const last = focusables[focusables.length - 1];
  if (e.shiftKey && (document.activeElement === first || document.activeElement === panel.value)) { e.preventDefault(); last.focus(); }
  else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
};

watch(open, (v) => document.documentElement.classList.toggle('overflow-hidden', v));

const onOpenEvent = (event) => {
  const requested = event.detail?.service;
  const valid = (config.value?.services ?? []).some((service) => service.key === requested);
  serviceKey.value = valid ? requested : '';
  form.service = serviceKey.value;
  step.value = valid ? 1 : 0;
  if (valid) loadAvailability();
  openDialog();
};
onMounted(() => window.addEventListener('zflow:book', onOpenEvent));
onBeforeUnmount(() => {
  window.removeEventListener('zflow:book', onOpenEvent);
  document.documentElement.classList.remove('overflow-hidden');
});
</script>

<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      leave-active-class="transition duration-150 ease-in"
      leave-to-class="opacity-0"
    >
      <div v-if="open" class="fixed inset-0 z-[60] overflow-y-auto bg-slate-950/60 backdrop-blur-sm" @keydown="onKeydown">
        <div class="flex min-h-full items-end justify-center sm:items-center sm:p-6">
          <Transition
            appear
            enter-active-class="transition duration-[250ms] ease-[cubic-bezier(0.22,1,0.36,1)]"
            enter-from-class="translate-y-4 opacity-0 sm:translate-y-0 sm:scale-95"
            enter-to-class="translate-y-0 opacity-100 sm:scale-100"
          >
            <div
              ref="panel"
              tabindex="-1"
              role="dialog"
              aria-modal="true"
              aria-labelledby="booking-title"
              class="flex max-h-[96dvh] pb-[env(safe-area-inset-bottom)] w-full max-w-3xl flex-col overflow-hidden rounded-t-2xl border border-line bg-card shadow-lift outline-none sm:max-h-[86dvh] [@media(max-height:480px)]:!block [@media(max-height:480px)]:!overflow-y-auto sm:rounded-2xl"
            >
              <!-- Header -->
              <div class="flex shrink-0 items-start justify-between gap-4 border-b border-line px-4 py-3 sm:px-6 sm:pb-4 sm:pt-5">
                <div>
                  <h2 id="booking-title" class="text-lg font-extrabold tracking-tight text-heading rtl:tracking-normal">{{ t('booking.title') }}</h2>
                  <p class="mt-0.5 text-sm text-muted [@media(max-height:480px)]:sr-only">{{ step === 3 ? t('booking.success_msg') : t('booking.subtitle') }}</p>
                </div>
                <button
                  type="button"
                  class="-me-1.5 -mt-1.5 grid h-11 w-11 shrink-0 place-items-center rounded-md text-muted transition hover:bg-elevated hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
                  :aria-label="t('booking.close')"
                  @click="closeDialog"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
                </button>
              </div>

              <!-- Progress -->
              <ol v-if="step < 3" class="flex flex-wrap shrink-0 items-center gap-1 px-4 pt-2 sm:px-6 sm:pt-4 sm:gap-2" :aria-label="t('booking.title')">
                <li v-for="(label, i) in stepLabels" :key="label" class="flex items-center gap-1 sm:gap-2" :aria-current="i === step ? 'step' : undefined">
                  <span
                    class="flex h-6 w-6 items-center justify-center rounded-full border text-[11px] font-bold transition"
                    :class="i < step
                      ? 'border-accent bg-accent text-brand-dark'
                      : i === step
                        ? 'border-accent text-accent-700 dark:text-accent-300 ring-2 ring-accent/40'
                        : 'border-line text-muted'"
                    :aria-hidden="i <= step ? undefined : 'true'"
                  >
                    <svg v-if="i < step" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/></svg>
                    <template v-else>{{ i + 1 }}</template>
                  </span>
                  <span class="text-xs font-semibold" :class="i === step ? 'text-heading' : 'max-[380px]:sr-only text-muted'">{{ label }}</span>
                  <svg v-if="i < stepLabels.length - 1" class="mx-1 h-3 w-3 text-muted rtl:-scale-x-100 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
                </li>
              </ol>

              <!-- Content -->
              <div ref="content" class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-4 py-4 sm:px-6 sm:py-5">
                <Transition mode="out-in" @after-enter="focusStep" enter-active-class="transition duration-200 ease-out" enter-from-class="translate-y-1.5 opacity-0" leave-active-class="transition duration-150 ease-in" leave-to-class="translate-y-1.5 opacity-0">
                  <div v-if="step === 0" key="service" class="space-y-3">
                    <p class="text-sm font-semibold text-heading">{{ t('booking.select_service') }}</p>
                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                      <StepService
                        v-for="s in config?.services ?? []"
                        :key="s.key"
                        :service="s"
                        :selected="s.key === serviceKey"
                        @select="pickService"
                      />
                    </div>
                  </div>

                  <div v-else-if="step === 1" key="schedule">
                    <p v-if="scheduleError" class="mb-4 rounded-lg border border-red-300/60 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-500/30 dark:bg-red-500/15 dark:text-red-300" role="alert">
                      {{ t('booking.errors.' + scheduleError) }}
                    </p>
                    <StepSchedule
                      :days="days"
                      :page-start="pageStart"
                      :selected-date="date"
                      :selected-time="time"
                      :availability="availability?.slots ?? null"
                      :timezone="availability?.timezone ?? config?.timezone ?? 'UTC'"
                      :loading="loadingSlots"
                      :load-error="loadError"
                      @pick-date="pickDate"
                      @pick-time="pickTime"
                      @prev="pageStart = Math.max(0, pageStart - 7)"
                      @next="pageStart = Math.min(Math.max(0, days.length - 7), pageStart + 7)"
                      @retry="loadAvailability"
                    />
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-2">
                      <button type="button" class="btn btn-sm btn-outline" @click="step = 0">{{ t('booking.back') }}</button>
                      <button
                        type="button"
                        class="btn btn-sm rounded-full bg-accent-500 text-brand-950 shadow-lg shadow-accent-500/20 hover:bg-accent-400 focus-visible:outline-accent-400"
                        :disabled="!canContinue"
                        @click="step = 2"
                      >{{ t('booking.next') }}</button>
                    </div>
                  </div>

                  <div v-else-if="step === 2" key="details">
                    <StepDetails
                      :form="form"
                      :service-key="serviceKey"
                      :service-duration="selectedService?.duration ?? null"
                      :date-label="dateLabel"
                      :time-label="time || ''"
      :request-error="requestError"
                      :local-errors="localErrors"
                      @back="step = 1"
                      @change-time="goSchedule"
                      @submit="submit"
                    />
                    <div class="mt-6 flex items-center justify-between">
                      <button type="button" class="btn btn-sm btn-outline" @click="step = 1">{{ t('booking.back') }}</button>
                      <button
                        type="button"
                        class="btn rounded-full bg-accent-500 px-6 text-brand-950 shadow-lg shadow-accent-500/20 hover:bg-accent-400 focus-visible:outline-accent-400"
                        :disabled="form.processing"
                        @click="submit"
                      >
                        {{ form.processing ? t('booking.submitting') : t('booking.confirm') }}
                        <svg v-if="form.processing" class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a9 9 0 1 1-9-9" stroke-linecap="round"/></svg>
                      </button>
                    </div>
                  </div>

                  <div v-else key="success" class="success-screen py-2 text-center">
                    <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-green-500/15 text-green-600 dark:text-green-400">
                      <svg class="check-anim h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <circle class="check-circle" cx="12" cy="12" r="10" />
                        <path class="check-mark" stroke-linecap="round" stroke-linejoin="round" d="m7.5 12.5 3 3 6-6.5" />
                      </svg>
                    </span>
                    <h3 class="mt-4 text-xl font-extrabold tracking-tight text-heading rtl:tracking-normal">{{ successHeading }}</h3>
                    <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-body">{{ t('booking.success_msg') }}</p>

                    <p v-if="page.props.flash?.bookingReference" class="mt-2 text-sm font-semibold text-heading">
                      {{ t('booking.reference') }}: <span dir="ltr">#{{ page.props.flash.bookingReference }}</span>
                    </p>

                    <div class="mt-5 space-y-2.5 rounded-xl border border-line bg-elevated/50 p-4 text-start">
                      <div class="flex items-center justify-between gap-3">
                        <span class="text-sm text-muted">{{ t('booking.summary_service') }}</span>
                        <span class="text-sm font-semibold text-heading">{{ serviceTitle }}</span>
                      </div>
                      <div class="flex items-center justify-between gap-3">
                        <span class="text-sm text-muted">{{ t('booking.summary_date') }}</span>
                        <span class="text-sm font-semibold text-heading">{{ dateLabel }}</span>
                      </div>
                      <div class="flex items-center justify-between gap-3">
                        <span class="text-sm text-muted">{{ t('booking.summary_time') }}</span>
                        <span class="text-sm font-semibold text-heading" dir="ltr">{{ time }}</span>
                      </div>
                      <div class="flex items-center justify-between gap-3">
                        <span class="text-sm text-muted">{{ t('booking.summary_timezone') }}</span>
                        <span class="text-sm font-semibold text-heading" dir="ltr">{{ config?.timezone ?? 'UTC' }}</span>
                      </div>
                      <div class="flex items-center justify-between gap-3 border-t border-line pt-2.5">
                        <span class="text-sm text-muted">{{ t('booking.status_pending') }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/50 bg-amber-400/10 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:text-amber-300">
                          <span class="h-1.5 w-1.5 rounded-full bg-amber-500" aria-hidden="true"></span>
                          {{ t('booking.status_pending') }}
                        </span>
                      </div>
                    </div>

                    <p class="mt-4 text-sm text-muted">{{ t('booking.next_steps') }}</p>
                    <button type="button" class="btn btn-primary mt-5 w-full rounded-full" @click="closeDialog">{{ t('booking.back_to_website') }}</button>
                  </div>
                </Transition>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
/* Checkmark draw-in (global prefers-reduced-motion rule disables it). */
.success-screen { animation: success-enter .32s ease-out both; }
.check-circle, .check-mark { stroke-dasharray: 40; stroke-dashoffset: 40; animation: draw .45s ease-out forwards; }
.check-mark { stroke-dasharray: 24; stroke-dashoffset: 24; animation-delay: .25s; }
@keyframes success-enter { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: translateY(0); } }
@keyframes draw { to { stroke-dashoffset: 0; } }
</style>
