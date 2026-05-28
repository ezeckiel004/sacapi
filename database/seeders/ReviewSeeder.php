<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        $reviews = [
            [
                'product_name' => 'L\'Aura Classique',
                'user_name' => 'Emilie R.',
                'user_email' => 'emilie@luxe.fr',
                'rating' => 5,
                'comment' => 'Un sac absolument divin. Le cuir sent divinement bon, les finitions sont irréprochables. On sent le savoir-faire de l\'atelier. Le fermoir or brille magnifiquement.',
            ],
            [
                'product_name' => 'L\'Aura Classique',
                'user_name' => 'Camille L.',
                'user_email' => 'camille@luxury-world.com',
                'rating' => 4,
                'comment' => 'Très belle pièce, classe et intemporelle. Reçu élégamment emballé dans son coffret et pochon en satin. Légèrement plus petit en vrai que sur l\'image mais merveilleux.',
            ],
            [
                'product_name' => 'Le Cabas Horizon',
                'user_name' => 'Aurélie D.',
                'user_email' => 'aurelie.d@mac.com',
                'rating' => 5,
                'comment' => 'Mon sac de bureau quotidien. Spacieux, discret mais très premium. Mon macbook pro 13 s\'y glisse sans forcer. Les coutures croisées sont superbes.',
            ],
            [
                'product_name' => 'Le Tressé d\'Été',
                'user_name' => 'Victoire P.',
                'user_email' => 'victoire.p@nice.fr',
                'rating' => 5,
                'comment' => 'Le clou du spectacle pour mes vacances ! Ce tressage est d\'une finesse incroyable combiné à ce cuir jaune d\'or somptueux. Un vrai coup de cœur.',
            ],
        ];

        foreach ($reviews as $rev) {
            $product = $products->firstWhere('name', $rev['product_name']);
            if ($product) {
                Review::create([
                    'product_id' => $product->id,
                    'user_name' => $rev['user_name'],
                    'user_email' => $rev['user_email'],
                    'rating' => $rev['rating'],
                    'comment' => $rev['comment'],
                ]);
            }
        }
    }
}
