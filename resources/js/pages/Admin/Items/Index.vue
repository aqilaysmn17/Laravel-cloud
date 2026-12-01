<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Trash2 } from '@lucide/vue';
import ConditionBadge from '@/components/ConditionBadge.vue';
import { Button } from '@/components/ui/button';
import type { LabItem } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Data alat', href: '/admin/items' },
        ],
    },
});

defineProps<{
    items: LabItem[];
}>();

function remove(item: LabItem): void {
    if (window.confirm(`Hapus alat ${item.nama}?`)) {
        router.delete(`/admin/items/${item.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Data alat" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Data alat</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Kelola inventaris alat laboratorium dan ketersediaannya.
                </p>
            </div>
            <Button as-child>
                <Link href="/admin/items/create">
                    <Plus />
                    Tambah alat
                </Link>
            </Button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Jenis alat</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums">{{ items.length }}</p>
            </div>
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Total unit</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums">
                    {{ items.reduce((total, item) => total + item.stok, 0) }}
                </p>
            </div>
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Unit tersedia</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">
                    {{ items.reduce((total, item) => total + item.available_stock, 0) }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-sidebar-border/70 bg-card shadow-sm dark:border-sidebar-border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Kode</th>
                            <th class="px-4 py-3 font-medium">Nama alat</th>
                            <th class="px-4 py-3 font-medium">Kategori</th>
                            <th class="px-4 py-3 font-medium">Stok</th>
                            <th class="px-4 py-3 font-medium">Tersedia</th>
                            <th class="px-4 py-3 font-medium">Kondisi</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="item in items" :key="item.id" class="hover:bg-muted/30">
                            <td class="px-4 py-3 font-mono text-xs">{{ item.kode }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ item.nama }}</p>
                                <p class="text-xs text-muted-foreground">{{ item.lokasi || 'Tanpa lokasi' }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ item.kategori }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ item.stok }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="font-medium tabular-nums"
                                    :class="
                                        item.available_stock > 0
                                            ? 'text-emerald-600 dark:text-emerald-400'
                                            : 'text-red-600 dark:text-red-400'
                                    "
                                >
                                    {{ item.available_stock }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <ConditionBadge :kondisi="item.kondisi" />
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <Button variant="ghost" size="icon" as-child>
                                        <Link :href="`/admin/items/${item.id}/edit`" :aria-label="`Edit ${item.nama}`">
                                            <Pencil class="size-4" />
                                        </Link>
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        :aria-label="`Hapus ${item.nama}`"
                                        @click="remove(item)"
                                    >
                                        <Trash2 class="size-4 text-red-600 dark:text-red-400" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!items.length">
                            <td colspan="7" class="px-4 py-12 text-center text-sm text-muted-foreground">
                                Belum ada alat. Tambahkan alat pertama untuk memulai.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
