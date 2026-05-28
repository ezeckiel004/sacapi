<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        Coupon::create([
            'code' => 'AURA10',
            'type' => 'percentage',
            'value' => 10,
            'min_purchase' => 0,
            'max_uses' => null,
            'uses_count' => 0,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'BIENVENUE',
            'type' => 'percentage',
            'value' => 15,
            'min_purchase' => 200,
            'max_uses' => 100,
            'uses_count' => 0,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'LUXE50',
            'type' => 'fixed',
            'value' => 50,
            'min_purchase' => 500,
            'max_uses' => 50,
            'uses_count' => 0,
            'is_active' => true,
        ]);
    }
}
