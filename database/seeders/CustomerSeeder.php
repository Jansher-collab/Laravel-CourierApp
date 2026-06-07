<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name'    => 'Ali Ahmed',
                'email'   => 'ali@example.com',
                'phone'   => '03001111111',
                'city'    => 'Karachi',
                'address' => 'House 123, Block A, Karachi',
                'cnic'    => '42101-1234567-1',
            ],
            [
                'name'    => 'Sara Khan',
                'email'   => 'sara@example.com',
                'phone'   => '03002222222',
                'city'    => 'Lahore',
                'address' => 'House 456, Model Town, Lahore',
                'cnic'    => '35202-2345678-2',
            ],
            [
                'name'    => 'Usman Malik',
                'email'   => 'usman@example.com',
                'phone'   => '03003333333',
                'city'    => 'Islamabad',
                'address' => 'House 789, F-10, Islamabad',
                'cnic'    => '61101-3456789-3',
            ],
            [
                'name'    => 'Fatima Zahra',
                'email'   => 'fatima@example.com',
                'phone'   => '03004444444',
                'city'    => 'Peshawar',
                'address' => 'House 321, Hayatabad, Peshawar',
                'cnic'    => '17301-4567890-4',
            ],
            [
                'name'    => 'Bilal Hassan',
                'email'   => 'bilal@example.com',
                'phone'   => '03005555555',
                'city'    => 'Quetta',
                'address' => 'House 654, Satellite Town, Quetta',
                'cnic'    => '54400-5678901-5',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create([
                'name'      => $customer['name'],
                'email'     => $customer['email'],
                'phone'     => $customer['phone'],
                'city'      => $customer['city'],
                'address'   => $customer['address'],
                'cnic'      => $customer['cnic'],
                'is_active' => true,
            ]);
        }
    }
}