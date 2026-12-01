<script setup lang="ts">
import { computed } from 'vue';
import type { ItemCondition } from '@/types';

const props = defineProps<{
    kondisi: ItemCondition;
}>();

const styles: Record<ItemCondition, { label: string; class: string }> = {
    baik: {
        label: 'Baik',
        class: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30',
    },
    'rusak ringan': {
        label: 'Rusak ringan',
        class: 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30',
    },
    rusak: {
        label: 'Rusak',
        class: 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-400 dark:ring-red-500/30',
    },
};

const current = computed(
    () => styles[props.kondisi] ?? { label: props.kondisi, class: 'bg-muted text-muted-foreground' },
);
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset"
        :class="current.class"
    >
        {{ current.label }}
    </span>
</template>
