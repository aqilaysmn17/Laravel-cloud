<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { MapPin, Package, Search } from '@lucide/vue';
import { ref } from 'vue';
import ConditionBadge from '@/components/ConditionBadge.vue';
import LoanRequestDialog from '@/components/LoanRequestDialog.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { LabItem } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Daftar alat', href: '/mahasiswa/items' },
        ],
    },
});

const props = defineProps<{
    items: LabItem[];
    categories: string[];
    filters: {
        search: string;
        kategori: string;
    };
}>();

const search = ref(props.filters.search);
const kategori = ref(props.filters.kategori);
const selectedItem = ref<LabItem | null>(null);
const dialogOpen = ref(false);

function applyFilters(): void {
    router.get(
        '/mahasiswa/items',
        { search: search.value, kategori: kategori.value },
        { preserveState: true, preserveScroll: true },
    );
}

function clearFilters(): void {
    search.value = '';
    kategori.value = '';
    applyFilters();
}

function openRequest(item: LabItem): void {
    selectedItem.value = item;
    dialogOpen.value = true;
}
</script>

<template>
    <Head title="Daftar alat" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Daftar alat laboratorium</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Pilih alat yang tersedia lalu ajukan peminjaman dengan tanggal pinjam dan kembali.
            </p>
        </div>

        <form
            class="flex flex-col gap-3 rounded-xl border border-sidebar-border/70 bg-card p-4 shadow-sm sm:flex-row dark:border-sidebar-border"
            @submit.prevent="applyFilters"
        >
            <div class="relative flex-1">
                <Search class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input
                    v-model="search"
                    class="pl-9"
                    placeholder="Cari nama atau kode alat..."
                    aria-label="Cari alat"
                />
            </div>
            <select
                v-model="kategori"
                aria-label="Filter kategori"
                class="border-input focus-visible:ring-ring h-9 rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:ring-[3px] sm:w-48"
            >
                <option value="">Semua kategori</option>
                <option v-for="category in props.categories" :key="category" :value="category">
                    {{ category }}
                </option>
            </select>
            <div class="flex gap-2">
                <Button type="submit">
                    <Search class="size-4" />
                    Cari
                </Button>
                <Button type="button" variant="outline" @click="clearFilters">Reset</Button>
            </div>
        </form>

        <div v-if="props.items.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="item in props.items"
                :key="item.id"
                class="flex flex-col rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm transition-shadow hover:shadow-md dark:border-sidebar-border"
            >
                <div class="flex items-start justify-between gap-3">
                    <span
                        class="flex size-11 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400"
                    >
                        <Package class="size-5" />
                    </span>
                    <span
                        class="rounded-full px-2.5 py-1 text-xs font-medium tabular-nums"
                        :class="
                            item.available_stock > 0
                                ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                                : 'bg-red-50 text-red-700 dark:bg-red-500/10 dark:text-red-400'
                        "
                    >
                        {{ item.available_stock }} tersedia
                    </span>
                </div>

                <p class="mt-4 font-mono text-xs text-muted-foreground">{{ item.kode }}</p>
                <h2 class="mt-1 text-base font-semibold">{{ item.nama }}</h2>
                <p class="mt-1 text-xs text-muted-foreground">{{ item.kategori }}</p>
                <p class="mt-3 line-clamp-2 min-h-10 text-sm text-muted-foreground">
                    {{ item.deskripsi || 'Tidak ada deskripsi.' }}
                </p>

                <div class="mt-4 flex items-center gap-2 text-xs text-muted-foreground">
                    <MapPin class="size-3.5" />
                    {{ item.lokasi || 'Lokasi belum ditentukan' }}
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 border-t pt-4">
                    <ConditionBadge :kondisi="item.kondisi" />
                    <Button
                        size="sm"
                        :disabled="item.available_stock === 0 || item.kondisi === 'rusak'"
                        @click="openRequest(item)"
                    >
                        Ajukan pinjam
                    </Button>
                </div>
            </article>
        </div>

        <div
            v-else
            class="rounded-xl border border-dashed bg-card/50 p-12 text-center text-sm text-muted-foreground"
        >
            Tidak ada alat yang cocok dengan pencarian Anda.
        </div>
    </div>

    <LoanRequestDialog
        v-if="selectedItem"
        :item="selectedItem"
        :open="dialogOpen"
        @update:open="dialogOpen = $event"
    />
</template>
