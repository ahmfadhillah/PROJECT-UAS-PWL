<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class PetshopSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'type' => 'grooming', 'icon' => '✂️', 'name' => 'Grooming',
                'description' => 'Harga menyesuaikan jenis treatment dan berat badan hewan.',
                'price_note' => 'Mulai dari', 'price' => 40000,
                'options' => [
                    ['name' => 'Mandi Sehat', 'price' => 40000, 'price_big' => 45000],
                    ['name' => 'Mandi Kutu/Jamur', 'price' => 50000, 'price_big' => 55000],
                    ['name' => 'Mandi Lengkap Promo', 'price' => 60000, 'price_big' => 65000,
                     'normal_price' => 70000, 'normal_price_big' => 75000,
                     'note' => 'Free potong kuku + telinga'],
                ],
            ],
            [
                'type' => 'vet', 'icon' => '🩺', 'name' => 'Jasa Dokter Hewan',
                'description' => 'Vaksin dan pemeriksaan sesuai kebutuhan hewan. Periksa langsung di toko, booking lewat WhatsApp.',
                'price_note' => 'Vaksin mulai dari', 'price' => 150000,
                'options' => [
                    // Tambah layanan dokter lain di sini kalau harganya sudah ada
                    ['name' => 'Vaksin kucing (F3)', 'price' => 150000],
                ],
            ],
            [
                'type' => 'hotel', 'icon' => '🏨', 'name' => 'Pet Hotel',
                'description' => 'Penitipan hewan yang nyaman dan aman, harga dihitung per hari.',
                'price_note' => 'Per hari', 'price' => 30000,
                'options' => [
                    ['name' => 'Penitipan harian', 'price' => 30000],
                ],
            ],
        ];

        foreach ($data as $i => $row) {
            $options = $row['options'];
            unset($row['options']);

            $service = Service::updateOrCreate(
                ['name' => $row['name']],
                $row + ['sort_order' => $i, 'is_active' => true]
            );

            foreach ($options as $opt) {
                $service->options()->updateOrCreate(['name' => $opt['name']], $opt);
            }
        }
    }
}
