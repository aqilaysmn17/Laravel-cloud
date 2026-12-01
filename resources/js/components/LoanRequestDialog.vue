<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { watch } from 'vue';
import InputError from '@/components/InputError.vue';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import type { LabItem } from '@/types';

const props = defineProps<{
    item: LabItem;
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

function dateFromToday(days: number): string {
    const date = new Date();
    date.setDate(date.getDate() + days);
    const local = new Date(date.getTime() - date.getTimezoneOffset() * 60000);

    return local.toISOString().slice(0, 10);
}

function defaults() {
    return {
        item_id: props.item.id,
        tanggal_pinjam: dateFromToday(1),
        tanggal_kembali: dateFromToday(3),
        jumlah: 1,
        keperluan: '',
    };
}

const form = useForm(defaults());

watch(() => props.item.id, () => form.assign(defaults()), { immediate: true });

function submit(): void {
    form.post('/mahasiswa/loans', {
        preserveScroll: true,
        onSuccess: () => {
            form.assign(defaults());
            emit('update:open', false);
        },
    });
}
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="sm:max-w-xl">
            <DialogHeader>
                <DialogTitle>Ajukan peminjaman</DialogTitle>
                <DialogDescription>
                    {{ item.kode }} — {{ item.nama }}. Tersedia {{ item.available_stock }} unit.
                </DialogDescription>
            </DialogHeader>

            <form class="space-y-4" @submit.prevent="submit">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="tanggal_pinjam">Tanggal pinjam</Label>
                        <Input
                            id="tanggal_pinjam"
                            v-model="form.tanggal_pinjam"
                            type="date"
                            name="tanggal_pinjam"
                            required
                        />
                        <InputError :message="form.errors.tanggal_pinjam" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="tanggal_kembali">Tanggal kembali</Label>
                        <Input
                            id="tanggal_kembali"
                            v-model="form.tanggal_kembali"
                            type="date"
                            name="tanggal_kembali"
                            required
                        />
                        <InputError :message="form.errors.tanggal_kembali" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="jumlah">Jumlah unit</Label>
                        <Input
                            id="jumlah"
                            v-model.number="form.jumlah"
                            type="number"
                            min="1"
                            :max="Math.max(1, item.available_stock)"
                            name="jumlah"
                            required
                        />
                        <InputError :message="form.errors.jumlah" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="keperluan">Keperluan</Label>
                        <Input
                            id="keperluan"
                            v-model="form.keperluan"
                            name="keperluan"
                            placeholder="Contoh: Praktikum rangkaian AC"
                        />
                        <InputError :message="form.errors.keperluan" />
                    </div>
                </div>

                <p class="rounded-lg bg-muted px-3 py-2 text-xs text-muted-foreground">
                    Pengajuan akan menunggu persetujuan admin. Stok diperiksa kembali saat persetujuan.
                </p>

                <DialogFooter>
                    <Button type="button" variant="outline" @click="emit('update:open', false)">
                        Batal
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        Kirim pengajuan
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
