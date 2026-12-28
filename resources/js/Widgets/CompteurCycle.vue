<script setup lang="ts">
import { useDevice } from '@larahome/sdk'
const item = useDevice()
</script>
<template>
    <div class="mt-5 flex items-center gap-5">
      <svg viewBox="0 0 108 88" width="92" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true">
        <path d="M3 82H105M9 81V24L54 5 99 24V81" stroke-linejoin="round"/>
        <path d="M21 81V31H87V81" fill="#daeee6"/>
        <path v-for="n in 5" :key="n" :d="'M21 '+(23+n*9)+'H87'"/>
      </svg>
      <div><strong class="text-3xl">{{ item.value?.toLocaleString('fr-FR') ?? '—' }}</strong> cycles<p>{{ item.description }}</p></div>
    </div>
</template>
