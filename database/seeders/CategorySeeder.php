<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Sacs de luxe',
                'tagline' => 'Des silhouettes d\'art et pieces numérotées.',
                'image_url' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=400&auto=format&fit=crop',
                'sort_order' => 1,
            ],
            [
                'name' => 'Sacs à main',
                'tagline' => 'L\'élégance urbaine aux proportions divines.',
                'image_url' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=400&auto=format&fit=crop',
                'sort_order' => 2,
            ],
            [
                'name' => 'Sacs de voyage',
                'tagline' => 'Des intemporels de voyage prêts pour l\'aventure.',
                'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=400&auto=format&fit=crop',
                'sort_order' => 3,
            ],
            [
                'name' => 'Sacs fashion',
                'tagline' => 'Des créations audacieuses et textures sensuelles.',
                'image_url' => 'https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?q=80&w=400&auto=format&fit=crop',
                'sort_order' => 4,
            ],
            [
                'name' => 'Sacs scolaires',
                'tagline' => 'L\'excellence académique en cuir premium.',
                'image_url' => 'https://images.unsplash.com/photo-1547949003-9792a18a2601?q=80&w=400&auto=format&fit=crop',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'tagline' => $cat['tagline'],
                'image_url' => $cat['image_url'],
                'sort_order' => $cat['sort_order'],
            ]);
        }
    }
}
