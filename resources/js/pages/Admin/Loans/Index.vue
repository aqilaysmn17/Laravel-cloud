<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Check, RotateCcw, X } from '@lucide/vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import type { LabLoan } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Peminjaman', href: '/admin/loans' },
        ],
    },
});

const props = defineProps<{
    loans: LabLoan[];
    status: string;
    counts: Record<string, number>;
}>();

const filters = [
    { key: 'all', label: 'Semua' },
    { key: 'pending', label: 'Menunggu' },
    { key: 'approved', label: 'Disetujui' },
    { key: 'returned', label: 'Dikembalikan' },
    { key: 'rejected', label: 'Ditolak' },
];

function formatDate(value: string): string {
    return new Date(`${value}T00:00:00`).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function approve(loan: LabLoan): void {
    router.post(`/admin/loans/${loan.id}/approve`, {}, { preserveScroll: true });
}

function reject(loan: LabLoan): void {
    const note = window.prompt('Alasan penolakan (opsional):', '');

    if (note === null) {
        return;
    }

    router.post(`/admin/loans/${loan.id}/reject`, { catatan_admin: note }, { preserveScroll: true });
}

function markReturned(loan: LabLoan): void {
    router.post(`/admin/loans/${loan.id}/return`, {}, { preserveScroll: true });
}
</script>

<template>
    <Head title="Kelola peminjaman" />

    <div class="flex flex-1 flex-col gap-6 p-4 sm:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Kelola peminjaman</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Setujui, tolak, atau tandai pengembalian alat yang dipinjam.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <Link
                v-for="filter in filters"
                :key="filter.key"
                :href="filter.key === 'all' ? '/admin/loans' : `/admin/loans?status=${filter.key}`"
                class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-sm transition-colors"
                :class="
                    props.status === filter.key
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'bg-card text-muted-foreground hover:bg-muted'
                "
            >
                {{ filter.label }}
                <span
                    class="rounded-full px-1.5 py-0.5 text-[10px] font-semibold tabular-nums"
                    :class="props.status === filter.key ? 'bg-white/20' : 'bg-muted'"
                >
                    {{ props.counts[filter.key] ?? 0 }}
                </span>
            </Link>
        </div>

        <div class="overflow-hidden rounded-xl border border-sidebar-border/70 bg-card shadow-sm dark:border-sidebar-border">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="border-b bg-muted/40 text-xs uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th class="px-4 py-3 font-medium">Peminjam</th>
                            <th class="px-4 py-3 font-medium">Alat</th>
                            <th class="px-4 py-3 font-medium">Tanggal</th>
                            <th class="px-4 py-3 font-medium">Jumlah</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr v-for="loan in props.loans" :key="loan.id" class="hover:bg-muted/30">
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ loan.user?.name }}</p>
                                <p class="text-xs text-muted-foreground">{{ loan.user?.email }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium">{{ loan.item?.nama }}</p>
                                <p class="font-mono text-xs text-muted-foreground">{{ loan.item?.kode }}</p>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {{ formatDate(loan.tanggal_pinjam) }} — {{ formatDate(loan.tanggal_kembali) }}
                            </td>
                            <td class="px-4 py-3 tabular-nums">{{ loan.jumlah }} unit</td>
                            <td class="px-4 py-3">
                                <StatusBadge :status="loan.status" />
                                <p
                                    v-if="loan.catatan_admin && loan.status === 'rejected'"
                                    class="mt-1 max-w-48 truncate text-xs text-muted-foreground"
                                    :title="loan.catatan_admin"
                                >
                                    {{ loan.catatan_admin }}
                                </p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-1">
                                    <template v-if="loan.status === 'pending'">
                                        <Button
                                            size="sm"
                                            class="gap-1"
                                            @click="approve(loan)"
                                        >
                                            <Check class="size-4" />
                                            Setujui
                                        </Button>
                                        <Button
                                            size="sm"
                                            variant="outline"
                                            class="gap-1"
                                            @click="reject(loan)"
                                        >
                                            <X class="size-4" />
                                            Tolak
                                        </Button>
                                    </template>
                                    <Button
                                        v-else-if="loan.status === 'approved'"
                                        size="sm"
                                        variant="outline"
                                        class="gap-1"
                                        @click="markReturned(loan)"
                                    >
                                        <RotateCcw class="size-4" />
                                        Kembalikan
                                    </Button>
                                    <span v-else class="text-xs text-muted-foreground">—</span>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="!props.loans.length">
                            <td colspan="6" class="px-4 py-12 text-center text-sm text-muted-foreground">
                                Tidak ada peminjaman pada filter ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
