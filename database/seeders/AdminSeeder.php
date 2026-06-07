<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Super Admin',
            'email'     => 'admin@courier.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'phone'     => '03001234567',
            'city'      => 'Karachi',
            'address'   => 'Admin Office, Karachi',
            'is_active' => true,
        ]);
    }
}