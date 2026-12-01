<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the demo data for the laboratory loan system.
     */
    public function run(): void
    {
        $admin = $this->user('Admin Laboratorium', 'admin@lab.test', User::ROLE_ADMIN);
        $budi = $this->user('Budi Santoso', 'budi@lab.test', User::ROLE_MAHASISWA);
        $siti = $this->user('Siti Aminah', 'siti@lab.test', User::ROLE_MAHASISWA);

        $items = [
            ['kode' => 'LAB-001', 'nama' => 'Multimeter Digital', 'kategori' => 'Elektronik', 'deskripsi' => 'Alat ukur tegangan, arus, dan resistansi untuk praktikum rangkaian.', 'stok' => 6, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak A1'],
            ['kode' => 'LAB-002', 'nama' => 'Osiloskop Analog', 'kategori' => 'Elektronik', 'deskripsi' => 'Osiloskop 20 MHz untuk mengamati bentuk gelombang sinyal.', 'stok' => 3, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak A2'],
            ['kode' => 'LAB-003', 'nama' => 'Mikroskop Binokular', 'kategori' => 'Biologi', 'deskripsi' => 'Mikroskop dengan pembesaran hingga 1000x untuk praktikum sel.', 'stok' => 4, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak B1'],
            ['kode' => 'LAB-004', 'nama' => 'Proyektor LED', 'kategori' => 'Multimedia', 'deskripsi' => 'Proyektor portabel untuk presentasi dan demonstrasi kelas.', 'stok' => 2, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak C1'],
            ['kode' => 'LAB-005', 'nama' => 'Laptop Laboratorium', 'kategori' => 'Komputer', 'deskripsi' => 'Laptop untuk pengolahan data dan simulasi praktikum.', 'stok' => 5, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak C2'],
            ['kode' => 'LAB-006', 'nama' => 'Termometer Digital', 'kategori' => 'Kimia', 'deskripsi' => 'Termometer digital untuk mengukur suhu larutan secara akurat.', 'stok' => 8, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak D1'],
            ['kode' => 'LAB-007', 'nama' => 'Timbangan Analitik', 'kategori' => 'Kimia', 'deskripsi' => 'Timbangan presisi 0,01 gram untuk penimbangan bahan kimia.', 'stok' => 2, 'kondisi' => Item::KONDISI_RUSAK_RINGAN, 'lokasi' => 'Rak D2'],
            ['kode' => 'LAB-008', 'nama' => 'Kamera DSLR', 'kategori' => 'Multimedia', 'deskripsi' => 'Kamera untuk dokumentasi kegiatan dan hasil praktikum.', 'stok' => 3, 'kondisi' => Item::KONDISI_BAIK, 'lokasi' => 'Rak C3'],
        ];

        foreach ($items as $data) {
            Item::firstOrCreate(['kode' => $data['kode']], $data);
        }

        if (Loan::count() > 0) {
            return;
        }

        Loan::create([
            'user_id' => $budi->id,
            'item_id' => Item::where('kode', 'LAB-002')->value('id'),
            'tanggal_pinjam' => today()->addDay()->toDateString(),
            'tanggal_kembali' => today()->addDays(3)->toDateString(),
            'jumlah' => 1,
            'keperluan' => 'Praktikum rangkaian AC',
            'status' => Loan::STATUS_PENDING,
        ]);

        Loan::create([
            'user_id' => $siti->id,
            'item_id' => Item::where('kode', 'LAB-001')->value('id'),
            'tanggal_pinjam' => today()->toDateString(),
            'tanggal_kembali' => today()->addDays(2)->toDateString(),
            'jumlah' => 2,
            'keperluan' => 'Pengukuran tegangan proyek akhir',
            'status' => Loan::STATUS_APPROVED,
            'approved_by' => $admin->id,
            'approved_at' => now(),
        ]);

        Loan::create([
            'user_id' => $budi->id,
            'item_id' => Item::where('kode', 'LAB-006')->value('id'),
            'tanggal_pinjam' => today()->subDays(10)->toDateString(),
            'tanggal_kembali' => today()->subDays(8)->toDateString(),
            'jumlah' => 1,
            'keperluan' => 'Praktikum termodinamika',
            'status' => Loan::STATUS_RETURNED,
            'approved_by' => $admin->id,
            'approved_at' => today()->subDays(11),
            'returned_at' => today()->subDays(8)->endOfDay(),
        ]);

        Loan::create([
            'user_id' => $siti->id,
            'item_id' => Item::where('kode', 'LAB-005')->value('id'),
            'tanggal_pinjam' => today()->addDays(2)->toDateString(),
            'tanggal_kembali' => today()->addDays(4)->toDateString(),
            'jumlah' => 1,
            'keperluan' => 'Analisis data eksperimen',
            'status' => Loan::STATUS_PENDING,
        ]);
    }

    private function user(string $name, string $email, string $role): User
    {
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => 'password', 'role' => $role],
        );

        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}
