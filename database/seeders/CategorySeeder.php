<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('categories')->insert([

            [
                'name' => 'Makanan',
                'description' => 'Produk makanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'name' => 'Minuman',
                'description' => 'Produk minuman',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'name' => 'Alat Tulis Kantor',
                'description' => 'Produk ATK',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
