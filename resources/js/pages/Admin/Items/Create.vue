<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import ItemForm from '@/components/ItemForm.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Data alat', href: '/admin/items' },
            { title: 'Tambah alat', href: '/admin/items/create' },
        ],
    },
});
</script>

<template>
    <Head title="Tambah alat" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <Heading
            variant="small"
            title="Tambah alat"
            description="Isi informasi alat baru yang akan tersedia untuk dipinjam."
        />

        <div class="max-w-3xl rounded-xl border border-sidebar-border/70 bg-card p-6 shadow-sm dark:border-sidebar-border">
            <ItemForm />
        </div>
    </div>
</template>
