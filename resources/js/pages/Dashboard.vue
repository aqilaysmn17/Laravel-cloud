<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ClipboardList, Package } from '@lucide/vue';
import { computed } from 'vue';
import StatsCard from '@/components/StatsCard.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';
import type { LabItem, LabLoan, Role, StatCard } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    role: Role;
    stats: StatCard[];
    pendingLoans?: LabLoan[];
    availableItems?: LabItem[];
    recentLoans: LabLoan[];
}>();

const user = computed(() => usePage().props.auth.user);

function formatDate(value: string): string {
    return new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <section
            class="relative overflow-hidden rounded-2xl border border-sidebar-border/70 bg-gradient-to-br from-emerald-500/10 via-card to-card p-6 sm:p-8 dark:border-sidebar-border"
        >
            <div class="relative z-10 max-w-2xl">
                <span
                    class="inline-flex items-center rounded-full bg-emerald-500/10 px-3 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-500/30 dark:text-emerald-400"
                >
                    Sistem Peminjaman Alat Laboratorium
                </span>
                <h1 class="mt-4 text-2xl font-semibold tracking-tight sm:text-3xl">
                    Selamat datang, {{ user.name }}
                </h1>
                <p class="mt-2 text-sm text-muted-foreground sm:text-base">
                    <template v-if="props.role === 'admin'">
                        Kelola inventaris alat dan tinjau pengajuan peminjaman mahasiswa dari satu tempat.
                    </template>
                    <template v-else>
                        Temukan alat yang tersedia, ajukan peminjaman, dan pantau statusnya di sini.
                    </template>
                </p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <Button as-child>
                        <Link :href="props.role === 'admin' ? '/admin/loans' : '/mahasiswa/items'">
                            {{ props.role === 'admin' ? 'Tinjau pengajuan' : 'Lihat daftar alat' }}
                            <ArrowRight />
                        </Link>
                    </Button>
                    <Button as-child variant="outline">
                        <Link :href="props.role === 'admin' ? '/admin/items' : '/mahasiswa/loans'">
                            {{ props.role === 'admin' ? 'Kelola alat' : 'Riwayat saya' }}
                        </Link>
                    </Button>
                </div>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <StatsCard v-for="stat in props.stats" :key="stat.label" :stat="stat" />
        </section>

        <section class="grid gap-6 lg:grid-cols-2">
            <div
                v-if="props.role === 'admin'"
                class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
            >
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">Menunggu persetujuan</h2>
                        <p class="text-xs text-muted-foreground">Pengajuan terbaru dari mahasiswa</p>
                    </div>
                    <Link
                        href="/admin/loans"
                        class="text-xs font-medium text-emerald-600 hover:underline dark:text-emerald-400"
                    >
                        Lihat semua
                    </Link>
                </div>
                <div v-if="props.pendingLoans?.length" class="space-y-3">
                    <div
                        v-for="loan in props.pendingLoans"
                        :key="loan.id"
                        class="flex items-center gap-3 rounded-lg border border-border/70 p-3"
                    >
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400"
                        >
                            <ClipboardList class="size-4" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ loan.item?.nama }}</p>
                            <p class="truncate text-xs text-muted-foreground">
                                {{ loan.user?.name }} · {{ loan.jumlah }} unit · {{ formatDate(loan.tanggal_pinjam) }}
                            </p>
                        </div>
                        <StatusBadge :status="loan.status" />
                    </div>
                </div>
                <p v-else class="rounded-lg bg-muted/50 p-6 text-center text-sm text-muted-foreground">
                    Tidak ada pengajuan yang menunggu persetujuan.
                </p>
            </div>

            <div
                v-else
                class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
            >
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">Alat siap dipinjam</h2>
                        <p class="text-xs text-muted-foreground">Pilihan terbaru dari laboratorium</p>
                    </div>
                    <Link
                        href="/mahasiswa/items"
                        class="text-xs font-medium text-emerald-600 hover:underline dark:text-emerald-400"
                    >
                        Lihat semua
                    </Link>
                </div>
                <div v-if="props.availableItems?.length" class="grid gap-3 sm:grid-cols-2">
                    <div
                        v-for="item in props.availableItems"
                        :key="item.id"
                        class="rounded-lg border border-border/70 p-3"
                    >
                        <div class="flex items-start gap-3">
                            <span
                                class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400"
                            >
                                <Package class="size-4" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium">{{ item.nama }}</p>
                                <p class="text-xs text-muted-foreground">{{ item.kategori }}</p>
                            </div>
                        </div>
                        <p class="mt-3 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                            {{ item.available_stock }} unit tersedia
                        </p>
                    </div>
                </div>
                <p v-else class="rounded-lg bg-muted/50 p-6 text-center text-sm text-muted-foreground">
                    Belum ada alat yang tersedia saat ini.
                </p>
            </div>

            <div
                class="rounded-xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
            >
                <div class="mb-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">Aktivitas peminjaman</h2>
                        <p class="text-xs text-muted-foreground">
                            {{ props.role === 'admin' ? 'Transaksi terbaru seluruh mahasiswa' : 'Riwayat terbaru Anda' }}
                        </p>
                    </div>
                    <Link
                        :href="props.role === 'admin' ? '/admin/loans' : '/mahasiswa/loans'"
                        class="text-xs font-medium text-emerald-600 hover:underline dark:text-emerald-400"
                    >
                        Detail
                    </Link>
                </div>
                <div v-if="props.recentLoans.length" class="space-y-3">
                    <div
                        v-for="loan in props.recentLoans"
                        :key="loan.id"
                        class="flex items-center gap-3 rounded-lg border border-border/70 p-3"
                    >
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ loan.item?.nama }}</p>
                            <p class="truncate text-xs text-muted-foreground">
                                {{ props.role === 'admin' ? loan.user?.name : loan.jumlah + ' unit' }} ·
                                {{ formatDate(loan.tanggal_pinjam) }} — {{ formatDate(loan.tanggal_kembali) }}
                            </p>
                        </div>
                        <StatusBadge :status="loan.status" />
                    </div>
                </div>
                <p v-else class="rounded-lg bg-muted/50 p-6 text-center text-sm text-muted-foreground">
                    Belum ada aktivitas peminjaman.
                </p>
            </div>
        </section>
    </div>
</template>
