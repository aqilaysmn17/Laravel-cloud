<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import ItemForm from '@/components/ItemForm.vue';
import type { LabItem } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Data alat', href: '/admin/items' },
            { title: 'Edit alat', href: '/admin/items' },
        ],
    },
});

defineProps<{
    item: LabItem;
}>();
</script>

<template>
    <Head title="Edit alat" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <Heading
            variant="small"
            title="Edit alat"
            description="Perbarui data alat, stok, dan kondisinya."
        />

        <div class="max-w-3xl rounded-xl border border-sidebar-border/70 bg-card p-6 shadow-sm dark:border-sidebar-border">
            <ItemForm :item="item" />
        </div>
    </div>
</template>
