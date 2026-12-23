<script setup>
import { computed } from 'vue';
import { useI18n } from '../../composables/useI18n';

// Step 2 — date strip (7-day pages) + time-slot grid for the chosen day.
// Slots come from the backend availability endpoint: the server is the single
// source of truth for lead time and already-accepted reservations.
const props = defineProps({
  days: { type: Array, required: true },        // [{ key, weekday, dayNum, closed, month }]
  pageStart: { type: Number, required: false, default: 0 }, // index of first visible day
  selectedDate: { type: String, default: '' },
  selectedTime: { type: String, default: '' },
  availability: { type: Object, default: null },
  timezone: { type: String, default: 'UTC' },
  loading: { type: Boolean, default: false },
  loadError: { type: Boolean, default: false },
});
const emit = defineEmits(['pick-date', 'pick-time', 'prev', 'next', 'retry']);
const { t, locale } = useI18n();

const tag = computed(() => (locale.value === 'ar' ? 'ar' : 'en'));
const visible = computed(() => props.days.slice(props.pageStart, props.pageStart + 7));
const canPrev = computed(() => props.pageStart > 0);
const canNext = computed(() => props.pageStart + 7 < props.days.length);

// Slots for the selected day: the response only lists days that still have
// availability, so an open-but-empty day reads as "no available times".
const slots = computed(() => {
  if (!props.selectedDate || !props.availability) return null;
  return props.availability[props.selectedDate] ?? [];
});
const dayClosed = computed(() => props.days.find((d) => d.key === props.selectedDate)?.closed ?? false);
</script>

<template>
  <div class="space-y-5">
    <div>
      <p class="text-sm font-semibold text-heading">{{ t('booking.choose_day') }}</p>
      <p class="mt-0.5 text-xs text-muted">{{ t('booking.tz_note').replace(':timezone', timezone) }}</p>

      <div class="mt-3 grid grid-cols-2 gap-2 sm:flex sm:items-stretch" role="group" :aria-label="t('booking.choose_day')">
        <button
          type="button"
          class="flex min-h-11 shrink-0 sm:w-10 items-center justify-center rounded-lg border border-line text-muted transition hover:border-accent/50 hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400 disabled:cursor-not-allowed disabled:opacity-35"
          :disabled="!canPrev"
          :aria-label="t('booking.prev_days')"
          @click="emit('prev')"
        >
          <svg class="h-4 w-4 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m15 5-7 7 7 7"/></svg>
        </button>

        <div class="col-span-2 row-start-2 grid flex-1 grid-cols-4 gap-1.5 sm:grid-cols-7">
          <button
            v-for="d in visible"
            :key="d.key"
            type="button"
            class="flex min-w-0 flex-col items-center rounded-lg border px-0.5 py-2 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
            :class="d.key === selectedDate
              ? 'border-accent bg-accent/10 ring-1 ring-accent'
              : d.closed
                ? 'cursor-not-allowed border-line/60 opacity-40'
                : 'border-line hover:border-accent/60 hover:bg-elevated'"
            :aria-pressed="d.key === selectedDate"
            :aria-disabled="d.closed || undefined"
            :disabled="d.closed"
            @click="emit('pick-date', d.key)"
          >
            <span class="text-[11px] font-medium uppercase text-muted">{{ d.weekday }}</span>
            <span class="text-sm font-extrabold" :class="[d.key === selectedDate ? 'text-heading' : 'text-body', d.closed && 'line-through']">{{ d.dayNum }}</span>
          </button>
        </div>

        <button
          type="button"
          class="flex min-h-11 shrink-0 sm:w-10 items-center justify-center rounded-lg border border-line text-muted transition hover:border-accent/50 hover:text-heading focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400 disabled:cursor-not-allowed disabled:opacity-35"
          :disabled="!canNext"
          :aria-label="t('booking.next_days')"
          @click="emit('next')"
        >
          <svg class="h-4 w-4 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7"/></svg>
        </button>
      </div>
    </div>

    <div>
      <p class="text-sm font-semibold text-heading">{{ t('booking.choose_time') }}</p>

      <div v-if="loading" class="mt-3 rounded-lg border border-line bg-elevated/50 px-4 py-6 text-center text-sm text-muted">
        {{ t('booking.loading') }}
      </div>

      <div v-else-if="loadError" class="mt-3 rounded-lg border border-line bg-elevated/50 px-4 py-6 text-center">
        <p class="text-sm text-muted">{{ t('booking.load_error') }}</p>
        <button type="button" class="btn btn-sm btn-outline mt-3" @click="emit('retry')">{{ t('booking.retry') }}</button>
      </div>

      <p v-else-if="dayClosed" class="mt-3 rounded-lg border border-line bg-elevated/50 px-4 py-6 text-center text-sm text-muted">
        {{ t('booking.closed') }}
      </p>

      <p v-else-if="selectedDate && slots && !slots.length" class="mt-3 rounded-lg border border-line bg-elevated/50 px-4 py-6 text-center text-sm text-muted">
        {{ t('booking.no_slots') }}
      </p>

      <div v-else-if="selectedDate" class="mt-3 grid grid-cols-2 min-[390px]:grid-cols-3 gap-1.5 sm:grid-cols-4" role="group" :aria-label="t('booking.choose_time')">
        <button
          v-for="s in slots"
          :key="s"
          type="button"
          dir="ltr"
          class="min-h-11 rounded-lg border px-1 py-2 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent-400"
          :class="s === selectedTime
            ? 'border-accent bg-accent/10 text-heading ring-1 ring-accent'
            : 'border-line text-body hover:border-accent/60 hover:bg-elevated'"
          :aria-pressed="s === selectedTime"
          @click="emit('pick-time', s)"
        >{{ s }}</button>
      </div>

      <p v-else class="mt-3 px-1 text-sm text-muted">{{ t('booking.choose_day') }}</p>
    </div>
  </div>
</template>
