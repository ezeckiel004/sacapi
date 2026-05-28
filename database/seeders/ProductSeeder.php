<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductColor;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat->name] = $cat->id;
        }

        $products = [
            [
                'name' => 'L\'Aura Classique',
                'category' => 'Sacs de luxe',
                'description' => 'Le sac iconique de Maison Aura, taillé dans un seul tenant de cuir de Toscane grainé. Fermoir magnétique plaqué or 24 carats, intérieur logoté toucher velours. Pièce numérotée et poinçonnée par l\'atelier florentin.',
                'price' => 950,
                'old_price' => 1200,
                'rating' => 4.8,
                'stock' => 12,
                'is_new' => false,
                'is_promo' => true,
                'sku' => 'M-AURA-10001',
                'features' => [
                    'Cuir de vachette grainé de Toscane',
                    'Fermoir magnétique plaqué or 24K',
                    'Intérieur logoté toucher velours',
                    'Série numérotée poinçonnée',
                    'Bandoulière amovible ajustable',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10001',
                    'Dimensions' => '28 x 20 x 12 cm',
                    'Poids' => '520g',
                    'Fermoir' => 'Magnétique doré',
                    'Matière' => 'Cuir de vachette',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#8c6239', 'name' => 'Cognac'],
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                    ['hex' => '#e2ceb8', 'name' => 'Sable Nude'],
                ],
            ],
            [
                'name' => 'Le Cabas Horizon',
                'category' => 'Sacs à main',
                'description' => 'Le cabas spacieux et élégant pour le quotidien. Cuir souple et résistant, coutures croisées décoratives. Parfait pour y glisser un MacBook Pro 13 et vos essentiels.',
                'price' => 490,
                'rating' => 4.5,
                'stock' => 25,
                'is_new' => true,
                'is_promo' => false,
                'sku' => 'M-AURA-10002',
                'features' => [
                    'Cuir souple pleine fleur',
                    'Poche intérieure zippée sécurisée',
                    'Coutures croisées décoratives',
                    'Anses renforcées confortables',
                    'Fond structuré autoportant',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10002',
                    'Dimensions' => '38 x 30 x 14 cm',
                    'Poids' => '680g',
                    'Fermoir' => 'Aimanté caché',
                    'Matière' => 'Cuir pleine fleur',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1605733513597-a8f8341084e6?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#e2ceb8', 'name' => 'Sable Nude'],
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                ],
            ],
            [
                'name' => 'L\'Échappée Weekend',
                'category' => 'Sacs de voyage',
                'description' => 'Le sac de voyage parfait pour les escapades de 2-3 jours. Cuir végétal robuste, compartiments multiples, bandoulière rembourrée. L\'art du voyage à la française.',
                'price' => 750,
                'rating' => 4.7,
                'stock' => 8,
                'is_new' => false,
                'is_promo' => false,
                'sku' => 'M-AURA-10003',
                'features' => [
                    'Cuir végétal tannage naturel',
                    'Compartiment chaussures séparé',
                    'Bandoulière rembourrée amovible',
                    'Pochette de voyage assortie incluse',
                    'Serrure à clé personnalisée',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10003',
                    'Dimensions' => '50 x 32 x 22 cm',
                    'Poids' => '1.2kg',
                    'Fermoir' => 'Zip YKK premium + serrure',
                    'Matière' => 'Cuir végétal',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#5a3a1f', 'name' => 'Brun Foncé'],
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                ],
            ],
            [
                'name' => 'Le Minuit Clutch',
                'category' => 'Sacs fashion',
                'description' => 'La pochette de soirée élégante et minimaliste. Cuir lisse noir profond, chaîne dorée amovible. L\'accessoire parfait pour les galas et événements.',
                'price' => 320,
                'rating' => 4.3,
                'stock' => 30,
                'is_new' => true,
                'is_promo' => false,
                'sku' => 'M-AURA-10004',
                'features' => [
                    'Cuir lisse noir profond',
                    'Chaîne dorée amovible',
                    'Intérieur satin microfibre',
                    'Miroir de poche intégré',
                    'Fermoir bijou plaqué or',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10004',
                    'Dimensions' => '24 x 14 x 5 cm',
                    'Poids' => '280g',
                    'Fermoir' => 'Bijou plaqué or',
                    'Matière' => 'Cuir lisse',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1598532163257-ae3c6b2524b6?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                    ['hex' => '#b83b3b', 'name' => 'Carmin'],
                    ['hex' => '#D0A352', 'name' => 'Or Fin'],
                ],
            ],
            [
                'name' => 'L\'Ovo Sculptural',
                'category' => 'Sacs de luxe',
                'description' => 'Pièce de collection aux lignes sculpturales uniques. Cuir rigide moulé, métallerie artistique plaquée or 24 carats. Édition limitée à 100 exemplaires numérotés.',
                'price' => 1850,
                'old_price' => 2200,
                'rating' => 5.0,
                'stock' => 3,
                'is_new' => false,
                'is_promo' => true,
                'sku' => 'M-AURA-10005',
                'features' => [
                    'Cuir rigide moulé main',
                    'Métallerie artistique or 24K',
                    'Édition limitée numérotée',
                    'Écrin de présentation sur mesure',
                    'Certificat d\'authenticité signé',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10005',
                    'Dimensions' => '22 x 18 x 10 cm',
                    'Poids' => '450g',
                    'Fermoir' => 'Torsade artistique or 24K',
                    'Matière' => 'Cuir rigide moulé',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                    ['hex' => '#D0A352', 'name' => 'Or Fin'],
                ],
            ],
            [
                'name' => 'Le Studio Minimal',
                'category' => 'Sacs à main',
                'description' => 'Le sac minimaliste et fonctionnel pour le bureau. Lignes épurées, cuir structuré, compartiment ordinateur. L\'élégance discrète au quotidien.',
                'price' => 420,
                'rating' => 4.4,
                'stock' => 18,
                'is_new' => false,
                'is_promo' => false,
                'sku' => 'M-AURA-10006',
                'features' => [
                    'Cuir structuré haute résistance',
                    'Compartiment ordinateur 13 pouces',
                    'Pochettes internes organisatrices',
                    'Dos rembourré confort',
                    'Bandoulière ajustable',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10006',
                    'Dimensions' => '35 x 28 x 10 cm',
                    'Poids' => '580g',
                    'Fermoir' => 'Zip premium + rabat aimanté',
                    'Matière' => 'Cuir structuré',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1584917865442-de89df76afd3?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#a82020', 'name' => 'Rouge Studio'],
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                    ['hex' => '#1f3a52', 'name' => 'Bleu Minuit'],
                ],
            ],
            [
                'name' => 'L\'Aventurier Urbain',
                'category' => 'Sacs scolaires',
                'description' => 'Le sac à dos urbain et résistant. Cuir traité imperméable, dos ergonomique, multiples rangements. Parfait pour les trajets quotidiens et les aventures urbaines.',
                'price' => 240,
                'rating' => 4.2,
                'stock' => 35,
                'is_new' => true,
                'is_promo' => false,
                'sku' => 'M-AURA-10007',
                'features' => [
                    'Cuir traité imperméable',
                    'Dos ergonomique rembourré',
                    'Poche antivol dos sécurisé',
                    'Port USB de charge intégré',
                    'Rangements multiples organisés',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10007',
                    'Dimensions' => '30 x 42 x 15 cm',
                    'Poids' => '750g',
                    'Fermoir' => 'Zip étanche YKK',
                    'Matière' => 'Cuir imperméabilisé',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1547949003-9792a18a2601?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#3c3c3c', 'name' => 'Gris Anthracite'],
                    ['hex' => '#141414', 'name' => 'Noir Satin'],
                ],
            ],
            [
                'name' => 'Le Tressé d\'Été',
                'category' => 'Sacs fashion',
                'description' => 'Le sac tressé main en cuir d\'or estival. Tressage artisanal d\'une finesse remarquable, doublure en lin naturel. La pièce maîtresse de vos vacances.',
                'price' => 580,
                'rating' => 4.9,
                'stock' => 7,
                'is_new' => true,
                'is_promo' => false,
                'sku' => 'M-AURA-10008',
                'features' => [
                    'Tressage artisanal main',
                    'Cuir d\'or estival souple',
                    'Doublure en lin naturel',
                    'Anse tressée confort',
                    'Pochette intérieure zippée',
                ],
                'specifications' => [
                    'Ref' => 'M-AURA-10008',
                    'Dimensions' => '32 x 24 x 12 cm',
                    'Poids' => '420g',
                    'Fermoir' => 'Bouton magnétique cuir',
                    'Matière' => 'Cuir tressé + lin',
                    'Origine' => 'Florence, Italie',
                ],
                'images' => [
                    'https://images.unsplash.com/photo-1622560480605-d83c853bc5c3?q=80&w=800&auto=format&fit=crop',
                    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=800&auto=format&fit=crop',
                ],
                'colors' => [
                    ['hex' => '#D0A352', 'name' => 'Or Estival'],
                    ['hex' => '#e2ceb8', 'name' => 'Sable Nude'],
                ],
            ],
        ];

        foreach ($products as $prod) {
            $categoryId = $categoryMap[$prod['category']] ?? 1;

            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $prod['name'],
                'slug' => Str::slug($prod['name']),
                'description' => $prod['description'],
                'price' => $prod['price'],
                'old_price' => $prod['old_price'] ?? null,
                'rating' => $prod['rating'],
                'stock' => $prod['stock'],
                'is_new' => $prod['is_new'],
                'is_promo' => $prod['is_promo'],
                'sku' => $prod['sku'],
                'features' => $prod['features'],
                'specifications' => $prod['specifications'],
            ]);

            foreach ($prod['images'] as $idx => $imageUrl) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'url' => $imageUrl,
                    'sort_order' => $idx,
                ]);
            }

            foreach ($prod['colors'] as $idx => $color) {
                ProductColor::create([
                    'product_id' => $product->id,
                    'hex_code' => $color['hex'],
                    'name' => $color['name'],
                    'sort_order' => $idx,
                ]);
            }
        }
    }
}
