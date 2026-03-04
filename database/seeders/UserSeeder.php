<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Rizky Munsyarief',
                'role_id' => Role::where('name', 'superadmin')->first()->id,
                'username' => 'rizkymunsyarief',
                'email' => 'r.munsyarief@gmail.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wahyu Satria',
                'role_id' => Role::where('name', 'admin')->first()->id,
                'username' => 'wahyusatria',
                'email' => 'wahyu@gmail.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Arifin',
                'role_id' => Role::where('name', 'kasir')->first()->id,
                'username' => 'arifin',
                'email' => 'arifin@gmail.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
