<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CourierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'     => 'Kurir Demo',
            'email'    => 'kurir@bekasmarket.com',
            'password' => Hash::make('password'),
            'role'     => 'kurir',
            'phone'    => '089998887776',
            'address'  => 'Pool Kurir BekasMarket, Jakarta Tengah',
        ]);
    }
}
