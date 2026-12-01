<script setup lang="ts">
import type { StatCard } from '@/types';

defineProps<{
    stat: StatCard;
}>();

const tones: Record<StatCard['tone'], string> = {
    blue: 'bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400',
    green: 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400',
    amber: 'bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400',
    violet: 'bg-violet-50 text-violet-600 dark:bg-violet-500/10 dark:text-violet-400',
};
</script>

<template>
    <div
        class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
    >
        <div class="flex items-start justify-between gap-4">
            <p class="text-sm font-medium text-muted-foreground">{{ stat.label }}</p>
            <span class="size-2.5 rounded-full" :class="tones[stat.tone]" />
        </div>
        <p class="mt-3 text-3xl font-semibold tracking-tight tabular-nums">
            {{ stat.value }}
        </p>
        <p class="mt-1 text-xs text-muted-foreground">{{ stat.hint }}</p>
    </div>
</template>
