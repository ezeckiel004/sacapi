<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            [
                'name' => 'Aura Luxe',
                'identifier' => 'aura-luxe',
                'bg_page' => '#FAF8F5',
                'text_primary' => '#2C2621',
                'text_muted' => '#7D7670',
                'accent' => '#BF986B',
                'accent_hover' => '#A88056',
                'card_bg' => '#FFFFFF',
                'border' => '#E5E5E5',
                'is_active' => true,
            ],
            [
                'name' => 'Classic Noir',
                'identifier' => 'classic-noir',
                'bg_page' => '#141414',
                'text_primary' => '#FAF8F5',
                'text_muted' => '#888888',
                'accent' => '#BF986B',
                'accent_hover' => '#D0A352',
                'card_bg' => '#1E1E1E',
                'border' => '#333333',
                'is_active' => false,
            ],
            [
                'name' => 'Nude Silk',
                'identifier' => 'nude-silk',
                'bg_page' => '#F5F0EB',
                'text_primary' => '#3D3530',
                'text_muted' => '#9B9189',
                'accent' => '#C4956A',
                'accent_hover' => '#B08050',
                'card_bg' => '#FFFFFF',
                'border' => '#E8E0D8',
                'is_active' => false,
            ],
            [
                'name' => 'Emerald Royal',
                'identifier' => 'emerald-royal',
                'bg_page' => '#F0F4F0',
                'text_primary' => '#1B473A',
                'text_muted' => '#5A7D6E',
                'accent' => '#2D7A5F',
                'accent_hover' => '#1B473A',
                'card_bg' => '#FFFFFF',
                'border' => '#D0DDD5',
                'is_active' => false,
            ],
        ];

        foreach ($themes as $theme) {
            Theme::create($theme);
        }
    }
}
