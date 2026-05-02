<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::firstOrCreate(
            ['email' => 'admin@bekasmarket.com'],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Penjual demo
        User::firstOrCreate(
            ['email' => 'penjual@bekasmarket.com'],
            [
                'name'     => 'Penjual Demo',
                'password' => Hash::make('password'),
                'role'     => 'penjual',
            ]
        );

        // Kategori default
        $categories = [
            'Elektronik', 'Fashion', 'Otomotif', 'Furnitur',
            'Olahraga', 'Buku & Alat Tulis', 'Hobi & Koleksi', 'Lainnya',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }
}
