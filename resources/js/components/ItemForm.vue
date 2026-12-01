<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import type { ItemCondition, LabItem } from '@/types';

const props = defineProps<{
    item?: LabItem;
}>();

const conditions: ItemCondition[] = ['baik', 'rusak ringan', 'rusak'];

const form = useForm({
    kode: props.item?.kode ?? '',
    nama: props.item?.nama ?? '',
    kategori: props.item?.kategori ?? '',
    deskripsi: props.item?.deskripsi ?? '',
    stok: props.item?.stok ?? 1,
    kondisi: props.item?.kondisi ?? 'baik',
    lokasi: props.item?.lokasi ?? '',
});

function submit(): void {
    if (props.item) {
        form.put(`/admin/items/${props.item.id}`);
    } else {
        form.post('/admin/items');
    }
}
</script>

<template>
    <form class="space-y-6" @submit.prevent="submit">
        <div class="grid gap-6 sm:grid-cols-2">
            <div class="grid gap-2">
                <Label for="kode">Kode alat</Label>
                <Input id="kode" v-model="form.kode" name="kode" placeholder="LAB-009" required />
                <InputError :message="form.errors.kode" />
            </div>

            <div class="grid gap-2">
                <Label for="nama">Nama alat</Label>
                <Input
                    id="nama"
                    v-model="form.nama"
                    name="nama"
                    placeholder="Contoh: Multimeter Digital"
                    required
                />
                <InputError :message="form.errors.nama" />
            </div>

            <div class="grid gap-2">
                <Label for="kategori">Kategori</Label>
                <Input
                    id="kategori"
                    v-model="form.kategori"
                    name="kategori"
                    placeholder="Contoh: Elektronik"
                    required
                />
                <InputError :message="form.errors.kategori" />
            </div>

            <div class="grid gap-2">
                <Label for="lokasi">Lokasi penyimpanan</Label>
                <Input
                    id="lokasi"
                    v-model="form.lokasi"
                    name="lokasi"
                    placeholder="Contoh: Rak A1"
                />
                <InputError :message="form.errors.lokasi" />
            </div>

            <div class="grid gap-2">
                <Label for="stok">Jumlah stok</Label>
                <Input
                    id="stok"
                    v-model.number="form.stok"
                    type="number"
                    min="0"
                    name="stok"
                    required
                />
                <InputError :message="form.errors.stok" />
            </div>

            <div class="grid gap-2">
                <Label for="kondisi">Kondisi</Label>
                <select
                    id="kondisi"
                    v-model="form.kondisi"
                    name="kondisi"
                    class="border-input focus-visible:ring-ring h-9 w-full rounded-md border bg-transparent px-3 py-1 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
                >
                    <option v-for="condition in conditions" :key="condition" :value="condition">
                        {{ condition }}
                    </option>
                </select>
                <InputError :message="form.errors.kondisi" />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="deskripsi">Deskripsi</Label>
            <textarea
                id="deskripsi"
                v-model="form.deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Spesifikasi atau keterangan singkat alat"
                class="border-input focus-visible:ring-ring flex min-h-20 w-full rounded-md border bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]"
            />
            <InputError :message="form.errors.deskripsi" />
        </div>

        <div class="flex items-center gap-3">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                {{ item ? 'Simpan perubahan' : 'Tambah alat' }}
            </Button>
            <Button type="button" variant="ghost" as-child>
                <a href="/admin/items">Batal</a>
            </Button>
        </div>
    </form>
</template>
