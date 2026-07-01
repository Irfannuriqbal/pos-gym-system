<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gym.local',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create Kasir User
        User::create([
            'name' => 'Kasir User',
            'email' => 'kasir@gym.local',
            'password' => Hash::make('kasir123'),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        // Create Sample Products
        $products = [
            [
                'name' => 'Sarung Tinju Professional',
                'description' => 'Sarung tinju berkualitas tinggi untuk latihan profesional',
                'category' => 'sarung_tinju',
                'price' => 350000,
                'stock' => 20,
                'sku' => 'GLOVE-PROF-001',
            ],
            [
                'name' => 'Sarung Tinju Pemula',
                'description' => 'Sarung tinju untuk pemula',
                'category' => 'sarung_tinju',
                'price' => 150000,
                'stock' => 30,
                'sku' => 'GLOVE-BEG-001',
            ],
            [
                'name' => 'Hand Wrap Putih',
                'description' => 'Hand wrap berkualitas untuk perlindungan tangan',
                'category' => 'handwrap',
                'price' => 50000,
                'stock' => 50,
                'sku' => 'WRAP-WHITE-001',
            ],
            [
                'name' => 'Hand Wrap Merah',
                'description' => 'Hand wrap warna merah',
                'category' => 'handwrap',
                'price' => 50000,
                'stock' => 40,
                'sku' => 'WRAP-RED-001',
            ],
            [
                'name' => 'Minuman Isotop',
                'description' => 'Minuman isotop untuk penggantian cairan',
                'category' => 'minuman',
                'price' => 25000,
                'stock' => 100,
                'sku' => 'DRINK-ISOTOP-001',
            ],
            [
                'name' => 'Minuman Protein',
                'description' => 'Minuman protein untuk recovery',
                'category' => 'minuman',
                'price' => 35000,
                'stock' => 80,
                'sku' => 'DRINK-PROTEIN-001',
            ],
            [
                'name' => 'Personal Training Session (1 Jam)',
                'description' => 'Sesi pelatihan personal dengan instruktur bersertifikat',
                'category' => 'personal_trainer',
                'price' => 200000,
                'stock' => 999,
                'sku' => 'TRAINER-1HR-001',
            ],
            [
                'name' => 'Personal Training Session (5 Jam)',
                'description' => 'Paket 5 sesi pelatihan personal',
                'category' => 'personal_trainer',
                'price' => 800000,
                'stock' => 999,
                'sku' => 'TRAINER-5HR-001',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@gym.local / admin123');
        $this->command->info('Kasir: kasir@gym.local / kasir123');
    }
}
