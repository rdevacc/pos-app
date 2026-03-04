<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('suppliers')->insert([

            [
                'id' => 1,
                'owner_name' => 'Koperasi Serba Prima',
                'owner_phone' => '081312345678',
                'description' => 'Supplier internal',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => 2,
                'owner_name' => 'Ihsan Amala',
                'owner_phone' => '081312345678',
                'description' => 'Supplier luar',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => 3,
                'owner_name' => 'Amalia',
                'owner_phone' => '081312345678',
                'description' => 'Supplier luar',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => 4,
                'owner_name' => 'Yayuk',
                'owner_phone' => '081312345678',
                'description' => 'Supplier luar',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => 5,
                'owner_name' => 'Triyani',
                'owner_phone' => '081312345678',
                'description' => 'Supplier luar',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
