<script setup>
defineProps({ family: { type: String, required: true } });
</script>

<template>
  <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.45"
    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <!-- A company record connected to finance, stock and staff. -->
    <g v-if="family === 'zoho'">
      <path d="M15 17V5h18v12M12 17h24M21 17v-5h6v5" />
      <path class="detail" d="M24 18v10M9 28v-5h30v5" />
      <rect v-for="x in [3, 18, 33]" :key="x" :x="x" y="29" width="12" height="13" rx="2.5" />
      <path class="detail" d="M7 37v-2m4 2v-4m11 0h4v4h-4zM37 38q2-3 4 0m-2-5v.5" />
    </g>
    <g v-else-if="family === 'software'">
      <rect x="3" y="7" width="42" height="34" rx="5" />
      <path d="M3 16h42M9 11.5h.4m5 0h.4" />
      <path class="detail" d="m16 23-6 5 6 5m16-10 6 5-6 5m-6-12-4 14" />
    </g>
    <g v-else-if="family === 'ai'">
      <rect x="8" y="10" width="32" height="22" rx="8" />
      <path d="M24 10V5m-2 0h4M4 19v5m40-5v5" />
      <path class="detail" d="M17 18v3m14-3v3m-11 5q4 3 8 0M24 33v6M13 40h22" />
      <circle v-for="x in [10, 38]" :key="x" :cx="x" cy="40" r="3" />
    </g>
    <g v-else-if="family === 'mobile'">
      <rect x="11" y="3" width="26" height="42" rx="5" />
      <path d="M21 8h6m-6 32h6" />
      <rect class="detail" x="16" y="13" width="16" height="9" rx="2" />
      <path class="detail" d="M16 28h2m5 0h9m-16 5h2m5 0h6" />
    </g>
    <g v-else-if="family === 'data'">
      <rect x="3" y="6" width="42" height="31" rx="4" />
      <path d="M24 37v5m-8 0h16" />
      <path class="detail" d="M10 30v-6m6 6V14m6 16V20M33 13a7 7 0 1 0 7 7h-7z" />
      <path d="M37 12q3 1 4 4" />
    </g>
    <g v-else-if="family === 'it'">
      <path d="M8 27a8 8 0 0 1 2-15 13 13 0 0 1 25 2 7 7 0 0 1 5 13" />
      <g v-for="y in [21, 33]" :key="y" :transform="'translate(11 '+y+')'">
        <rect width="26" height="9" rx="2.5" />
        <path class="detail" d="M5 4.5h.5m5 0h.5m6 0h4" />
      </g>
    </g>
  </svg>
</template>

<style scoped>
.detail { stroke: var(--node-accent); }
</style>
