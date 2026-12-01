<script setup lang="ts">
import { computed } from 'vue';
import type { LoanStatus } from '@/types';

const props = defineProps<{
    status: LoanStatus;
}>();

const styles: Record<LoanStatus, { label: string; class: string }> = {
    pending: {
        label: 'Menunggu',
        class: 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-amber-500/30',
    },
    approved: {
        label: 'Disetujui',
        class: 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/30',
    },
    rejected: {
        label: 'Ditolak',
        class: 'bg-red-50 text-red-700 ring-red-600/20 dark:bg-red-500/10 dark:text-red-400 dark:ring-red-500/30',
    },
    returned: {
        label: 'Dikembalikan',
        class: 'bg-sky-50 text-sky-700 ring-sky-600/20 dark:bg-sky-500/10 dark:text-sky-400 dark:ring-sky-500/30',
    },
};

const current = computed(
    () => styles[props.status] ?? { label: props.status, class: 'bg-muted text-muted-foreground' },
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
