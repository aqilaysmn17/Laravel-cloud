<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { CalendarDays, History } from '@lucide/vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import type { LabLoan } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Riwayat peminjaman', href: '/mahasiswa/loans' },
        ],
    },
});

const props = defineProps<{
    loans: LabLoan[];
}>();

function formatDate(value: string): string {
    return new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function cancel(loan: LabLoan): void {
    if (window.confirm('Batalkan pengajuan ini?')) {
        router.delete(`/mahasiswa/loans/${loan.id}`, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Riwayat peminjaman" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Riwayat peminjaman</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Pantau status pengajuan dan pengembalian alat Anda.
                </p>
            </div>
            <Button as-child variant="outline">
                <Link href="/mahasiswa/items">
                    <CalendarDays class="size-4" />
                    Pinjam alat lagi
                </Link>
            </Button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Total pengajuan</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums">{{ props.loans.length }}</p>
            </div>
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Sedang berjalan</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums text-amber-600 dark:text-amber-400">
                    {{ props.loans.filter((loan) => loan.status === 'approved').length }}
                </p>
            </div>
            <div class="rounded-xl border bg-card p-4 shadow-sm">
                <p class="text-xs text-muted-foreground">Sudah dikembalikan</p>
                <p class="mt-1 text-2xl font-semibold tabular-nums text-emerald-600 dark:text-emerald-400">
                    {{ props.loans.filter((loan) => loan.status === 'returned').length }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-sidebar-border/70 bg-card shadow-sm dark:border-sidebar-border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Alat</th>
                            <th class="px-4 py-3 font-medium">Tanggal pinjam</th>
                            <th class="px-4 py-3 font-medium">Tanggal kembali</th>
                            <th class="px-4 py-3 font-medium">Jumlah</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="loan in props.loans" :key="loan.id" class="hover:bg-muted/30">
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ loan.item?.nama }}</p>
                                <p class="font-mono text-xs text-muted-foreground">{{ loan.item?.kode }}</p>
                                <p v-if="loan.keperluan" class="mt-1 text-xs text-muted-foreground">
                                    {{ loan.keperluan }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ formatDate(loan.tanggal_pinjam) }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ formatDate(loan.tanggal_kembali) }}</td>
                            <td class="px-4 py-3 tabular-nums">{{ loan.jumlah }} unit</td>
                            <td class="px-4 py-3">
                                <StatusBadge :status="loan.status" />
                                <p
                                    v-if="loan.catatan_admin"
                                    class="mt-1 max-w-52 text-xs text-muted-foreground"
                                >
                                    {{ loan.catatan_admin }}
                                </p>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <Button
                                    v-if="loan.status === 'pending'"
                                    size="sm"
                                    variant="ghost"
                                    @click="cancel(loan)"
                                >
                                    Batalkan
                                </Button>
                                <span v-else class="inline-flex items-center gap-1 text-xs text-muted-foreground">
                                    <History class="size-3.5" />
                                    Selesai
                                </span>
                            </td>
                        </tr>
                        <tr v-if="!props.loans.length">
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-muted-foreground">
                                Belum ada riwayat peminjaman.
                                <Link href="/mahasiswa/items" class="font-medium text-emerald-600 hover:underline dark:text-emerald-400">
                                    Jelajahi alat
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
