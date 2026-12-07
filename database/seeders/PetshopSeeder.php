<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PetshopSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pakan Kucing',
            'Pakan Anjing',
            'Vitamin & Obat',
            'Aksesoris & Pasir',
        ];

        foreach ($categories as $categoryName) {
            Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName]
            );
        }

        $services = [
            [
                'type' => 'grooming',
                'name' => 'Mandi Sehat',
                'description' => 'Mandi bersih dengan sampo lembut, pengeringan hangat, dan parfum anabul.',
                'price' => 45000,
                'price_unit' => 'per sesi',
                'duration_minutes' => 60,
            ],
            [
                'type' => 'grooming',
                'name' => 'Mandi Kutu / Jamur',
                'description' => 'Perawatan khusus anti kutu dan anti jamur untuk menjaga kesehatan kulit & bulu.',
                'price' => 55000,
                'price_unit' => 'per sesi',
                'duration_minutes' => 75,
            ],
            [
                'type' => 'grooming',
                'name' => 'Mandi Lengkap Promo',
                'description' => 'Mandi lengkap termasuk pembersihan telinga dan potong kuku higienis.',
                'price' => 65000,
                'price_unit' => 'per sesi',
                'duration_minutes' => 90,
            ],
            [
                'type' => 'clinic',
                'name' => 'Pemeriksaan Umum & Konsultasi',
                'description' => 'Pemeriksaan kondisi kesehatan anabul langsung bersama dokter hewan di toko.',
                'price' => 50000,
                'price_unit' => 'per kunjungan',
                'duration_minutes' => 30,
            ],
            [
                'type' => 'clinic',
                'name' => 'Vaksinasi Kucing (F3)',
                'description' => 'Vaksinasi dasar kucing termasuk cek suhu dan kondisi kesehatan sebelum tindakan.',
                'price' => 150000,
                'price_unit' => 'per kunjungan',
                'duration_minutes' => 30,
            ],
            [
                'type' => 'boarding',
                'name' => 'Penitipan Harian (Pet Hotel)',
                'description' => 'Kandang bersih terpantau, pencatatan berat badan, serta update foto/video harian via WA.',
                'price' => 30000,
                'price_unit' => 'per malam',
                'duration_minutes' => null,
            ],
        ];

        foreach ($services as $row) {
            Service::updateOrCreate(
                ['name' => $row['name']],
                $row + ['is_active' => true]
            );
        }
    }
}
