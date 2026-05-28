<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Marilyn Aura (Vendeuse)',
            'email' => 'marilyn@maisonaura.com',
            'password' => Hash::make('password'),
            'is_admin' => true,
            'phone' => '+33 6 00 00 00 01',
        ]);
           User::create([
            'name' => 'Mariline Aura (Vendeuse)',
            'email' => 'mariline@maisonaura.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
            'phone' => '+33 6 00 00 00 01',
        ]);
        User::create([
            'name' => 'Client Privilégié',
            'email' => 'client@maisonaura.com',
            'password' => Hash::make('password'),
            'is_admin' => false,
            'phone' => '+33 6 00 00 00 02',
        ]);
    }
}
