<script setup>
defineProps({ family: { type: String, required: true } });
// A fixed structure and an independently moving part for each service.
const marks = {
  zoho: ['M4 14 16 7l12 7v14l-12 7-12-7Z M4 14l12 7 12-7 M16 21v14', 'M20 12 32 5l12 7v14l-12 7-12-7Z M20 12l12 7 12-7 M32 19v14'],
  software: ['M16 10 3 24l13 14 M32 10l13 14-13 14', 'M29 5 19 43 M24 5 14 43'],
  ai: ['M5 9h6c8 0 9 30 18 30h13 M5 39h6c8 0 9-30 18-30h13', 'M4 24h10m12 0h16 M14 24l6-6 6 6-6 6Z M36 18l6 6-6 6'],
  mobile: ['M12 4h22a4 4 0 0 1 4 4v32a4 4 0 0 1-4 4H12a4 4 0 0 1-4-4V8a4 4 0 0 1 4-4Z M20 39h6', 'M14 29 30 13 M19 13h11v11 M14 35l16-16'],
  data: ['M6 29v12h7V29Z M20 23v18h7V23Z M34 17v24h7V17Z', 'M5 21l13-9 8 2L41 4 M33 4h8v8'],
  it: ['M14 32H11A9 9 0 0 1 10 14a13 13 0 0 1 25 2 8 8 0 0 1 1 16h-3', 'M24 42V17 M16 25l8-8 8 8 M16 33l8-8 8 8'],
};
</script>

<template>
  <svg aria-hidden="true" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round" :class="'mark mark-' + family">
    <path :d="marks[family][0]" />
    <path :d="marks[family][1]" class="moving-part" />
  </svg>
</template>
