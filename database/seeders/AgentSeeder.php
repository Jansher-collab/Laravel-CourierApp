<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Agent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AgentSeeder extends Seeder
{
    public function run(): void
    {
        $agentsData = [
            [
                'city'   => 'Karachi',
                'branch' => 'Karachi Central Branch',
                'region' => 'South',
            ],
            [
                'city'   => 'Lahore',
                'branch' => 'Lahore Main Branch',
                'region' => 'Punjab',
            ],
            [
                'city'   => 'Islamabad',
                'branch' => 'Islamabad Branch',
                'region' => 'North',
            ],
            [
                'city'   => 'Peshawar',
                'branch' => 'Peshawar Branch',
                'region' => 'KPK',
            ],
            [
                'city'   => 'Quetta',
                'branch' => 'Quetta Branch',
                'region' => 'Balochistan',
            ],
        ];

        foreach ($agentsData as $index => $data) {
            $user = User::create([
                'name'      => 'Agent ' . $data['city'],
                'email'     => 'agent.' . strtolower($data['city']) . '@courier.com',
                'password'  => Hash::make('password'),
                'role'      => 'agent',
                'phone'     => '0300000' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'city'      => $data['city'],
                'address'   => $data['branch'] . ', ' . $data['city'],
                'is_active' => true,
            ]);

            Agent::create([
                'user_id'     => $user->id,
                'agent_code'  => 'AGT-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'branch_name' => $data['branch'],
                'city'        => $data['city'],
                'region'      => $data['region'],
                'phone'       => $user->phone,
                'address'     => $data['branch'] . ', ' . $data['city'],
                'is_active'   => true,
            ]);
        }
    }
}