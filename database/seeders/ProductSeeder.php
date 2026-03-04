<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([

            // ======================
            // PRODUK KOPERASI (15)
            // supplier_id = 1
            // ======================

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Indomie Goreng',
                'sku' => 'KOP-001',
                'price' => 3500,
                'stock' => 100,
                'unit' => 'pcs',
                'description' => 'Mie instan Indomie Goreng',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Indomie Soto',
                'sku' => 'KOP-002',
                'price' => 3500,
                'stock' => 80,
                'unit' => 'pcs',
                'description' => 'Mie instan rasa soto',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Aqua Botol 600ml',
                'sku' => 'KOP-003',
                'price' => 4000,
                'stock' => 120,
                'unit' => 'pcs',
                'description' => 'Air mineral Aqua',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Teh Botol Sosro',
                'sku' => 'KOP-004',
                'price' => 5000,
                'stock' => 90,
                'unit' => 'pcs',
                'description' => 'Minuman teh botol',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Pocari Sweat',
                'sku' => 'KOP-005',
                'price' => 7000,
                'stock' => 60,
                'unit' => 'pcs',
                'description' => 'Minuman isotonik',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Biskuit Roma Kelapa',
                'sku' => 'KOP-006',
                'price' => 8000,
                'stock' => 50,
                'unit' => 'pcs',
                'description' => 'Biskuit roma kelapa',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'SilverQueen Coklat',
                'sku' => 'KOP-007',
                'price' => 15000,
                'stock' => 40,
                'unit' => 'pcs',
                'description' => 'Coklat SilverQueen',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Good Day Cappuccino',
                'sku' => 'KOP-008',
                'price' => 2500,
                'stock' => 100,
                'unit' => 'pcs',
                'description' => 'Kopi instan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Kapal Api Special',
                'sku' => 'KOP-009',
                'price' => 2000,
                'stock' => 120,
                'unit' => 'pcs',
                'description' => 'Kopi hitam',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Tango Wafer',
                'sku' => 'KOP-010',
                'price' => 9000,
                'stock' => 70,
                'unit' => 'pcs',
                'description' => 'Wafer Tango',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Chitato',
                'sku' => 'KOP-011',
                'price' => 10000,
                'stock' => 50,
                'unit' => 'pcs',
                'description' => 'Snack kentang',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Ultra Milk',
                'sku' => 'KOP-012',
                'price' => 6000,
                'stock' => 80,
                'unit' => 'pcs',
                'description' => 'Susu UHT',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 2,
                'supplier_id' => 1,
                'name' => 'Floridina',
                'sku' => 'KOP-013',
                'price' => 4000,
                'stock' => 90,
                'unit' => 'pcs',
                'description' => 'Minuman jeruk',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Qtela',
                'sku' => 'KOP-014',
                'price' => 8000,
                'stock' => 60,
                'unit' => 'pcs',
                'description' => 'Keripik singkong',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 1,
                'name' => 'Oreo',
                'sku' => 'KOP-015',
                'price' => 9000,
                'stock' => 70,
                'unit' => 'pcs',
                'description' => 'Biskuit Oreo',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // ======================
            // PRODUK TITIPAN (5)
            // ======================

            [
                'category_id' => 1,
                'supplier_id' => 4,
                'name' => 'Nasi Bungkus',
                'sku' => 'TTP-001',
                'price' => 10000,
                'stock' => 20,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 4,
                'name' => 'Gorengan',
                'sku' => 'TTP-002',
                'price' => 2000,
                'stock' => 50,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 2,
                'name' => 'Buah Potong',
                'sku' => 'TTP-003',
                'price' => 10000,
                'stock' => 30,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 3,
                'name' => 'Cilok',
                'sku' => 'TTP-004',
                'price' => 10000,
                'stock' => 15,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 3,
                'name' => 'Dimsum',
                'sku' => 'TTP-005',
                'price' => 10000,
                'stock' => 20,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'category_id' => 1,
                'supplier_id' => 5,
                'name' => 'Bubur Sumsum',
                'sku' => 'TTP-006',
                'price' => 10000,
                'stock' => 20,
                'unit' => 'pcs',
                'description' => 'Titipan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
