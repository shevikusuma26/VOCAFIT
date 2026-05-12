<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipPrice;

class MembershipPriceSeeder extends Seeder
{
    public function run(): void
    {
        $prices = [
            [
                'category' => 'mahasiswa_vokasi',
                'category_label' => 'Mahasiswa Vokasi UNESA',
                'price' => 100000,
                'duration_days' => 30,
                'description' => 'Khusus untuk mahasiswa aktif Fakultas Vokasi UNESA. Tunjukkan KTM saat registrasi.',
                'is_active' => true,
            ],
            [
                'category' => 'mahasiswa_unesa',
                'category_label' => 'Mahasiswa UNESA',
                'price' => 150000,
                'duration_days' => 30,
                'description' => 'Untuk mahasiswa aktif UNESA (non-Vokasi). Tunjukkan KTM saat registrasi.',
                'is_active' => true,
            ],
            [
                'category' => 'dosen_karyawan',
                'category_label' => 'Dosen/Karyawan UNESA',
                'price' => 200000,
                'duration_days' => 30,
                'description' => 'Untuk dosen dan karyawan aktif UNESA. Tunjukkan ID pegawai saat registrasi.',
                'is_active' => true,
            ],
            [
                'category' => 'umum',
                'category_label' => 'Umum',
                'price' => 300000,
                'duration_days' => 30,
                'description' => 'Untuk masyarakat umum. Tunjukkan KTP saat registrasi.',
                'is_active' => true,
            ],
        ];

        foreach ($prices as $price) {
            MembershipPrice::updateOrCreate(
                ['category' => $price['category']],
                $price
            );
        }
    }
}
