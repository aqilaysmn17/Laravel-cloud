export type Role = 'admin' | 'mahasiswa';

export type LoanStatus = 'pending' | 'approved' | 'rejected' | 'returned';

export type ItemCondition = 'baik' | 'rusak ringan' | 'rusak';

export type LabItem = {
    id: number;
    kode: string;
    nama: string;
    kategori: string;
    deskripsi: string | null;
    stok: number;
    available_stock: number;
    kondisi: ItemCondition;
    lokasi: string | null;
    created_at: string;
    updated_at: string;
};

export type LoanUser = {
    id: number;
    name: string;
    email?: string;
};

export type LabLoan = {
    id: number;
    user_id: number;
    item_id: number;
    tanggal_pinjam: string;
    tanggal_kembali: string;
    jumlah: number;
    keperluan: string | null;
    status: LoanStatus;
    catatan_admin: string | null;
    approved_at: string | null;
    returned_at: string | null;
    created_at: string;
    updated_at: string;
    user?: LoanUser;
    item?: Pick<LabItem, 'id' | 'kode' | 'nama' | 'kategori'>;
};

export type StatCard = {
    label: string;
    value: number;
    hint: string;
    tone: 'blue' | 'green' | 'amber' | 'violet';
};
