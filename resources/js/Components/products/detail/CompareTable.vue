<script setup>
// Balanced competitive comparison: a real table from md+ (with the Zoho
// column highlighted) and stacked per-criterion blocks on small screens so
// the comparison stays readable on phones without horizontal scrolling.
defineProps({
  columns: { type: Array, required: true },   // e.g. ['Zoho CRM', 'Salesforce', 'HubSpot', 'Dynamics 365']
  rows: { type: Array, required: true },       // e.g. [['Core purpose', '…', '…', '…', '…'], …]
});
</script>

<template>
  <!-- Table: md and up -->
  <div class="hidden overflow-x-auto md:block">
    <table class="w-full min-w-[52rem] border-collapse text-start text-sm">
      <thead>
        <tr>
          <th scope="col" class="w-44 border-b border-line px-4 py-3 text-start text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal"></th>
          <th v-for="(col, i) in columns" :key="col" scope="col"
              class="border-b border-line px-4 py-3 text-start align-bottom"
              :class="i === 0 ? 'bg-accent/10' : ''"
          >
            <span class="block text-xs font-bold uppercase tracking-wider rtl:tracking-normal" :class="i === 0 ? 'text-accent-800 dark:text-accent-300' : 'text-heading'">{{ col }}</span>
            <span v-if="i === 0" class="mt-1 inline-block rounded-full bg-accent/15 px-2 py-0.5 text-[10px] font-bold text-accent-800 dark:text-accent-300">Zoho</span>
          </th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="row in rows" :key="String(row[0])" class="align-top">
          <th scope="row" class="border-b border-line/60 px-4 py-3.5 text-start text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal">{{ row[0] }}</th>
          <td v-for="(cell, i) in row.slice(1)" :key="i"
              class="border-b border-line/60 px-4 py-3.5 leading-relaxed"
              :class="i === 0 ? 'bg-accent/5 font-medium text-heading' : 'text-body'"
          >{{ cell }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Stacked blocks: below md -->
  <div class="grid gap-3 md:hidden">
    <div v-for="row in rows" :key="String(row[0])" class="rounded-xl border border-line bg-card p-4">
      <h4 class="text-xs font-bold uppercase tracking-wider text-muted rtl:tracking-normal">{{ row[0] }}</h4>
      <dl class="mt-3 space-y-3">
        <div v-for="(col, i) in columns" :key="col" class="rounded-lg p-3" :class="i === 0 ? 'bg-accent/10' : 'bg-elevated/60'">
          <dt class="flex items-center gap-1.5 text-xs font-bold" :class="i === 0 ? 'text-accent-800 dark:text-accent-300' : 'text-heading'">
            {{ col }}
            <span v-if="i === 0" class="rounded-full bg-accent/15 px-1.5 py-px text-[9px] font-bold text-accent-800 dark:text-accent-300">Zoho</span>
          </dt>
          <dd class="mt-1 text-sm leading-relaxed text-body">{{ row[i + 1] }}</dd>
        </div>
      </dl>
    </div>
  </div>
</template>
