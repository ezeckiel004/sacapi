<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        $orders = [
            [
                'order_number' => 'AURA-29471',
                'customer_name' => 'Clémence Dubois',
                'customer_email' => 'clemence.dubois@me.com',
                'customer_phone' => '+33 6 45 89 23 11',
                'address' => '14 Rue du Faubourg Saint-Honoré',
                'city' => 'Paris',
                'postal_code' => '75008',
                'payment_method' => 'card',
                'status' => 'Livré',
                'items' => [
                    ['product_name' => 'L\'Aura Classique', 'quantity' => 1, 'color' => '#8c6239'],
                ],
            ],
            [
                'order_number' => 'AURA-29472',
                'customer_name' => 'Sophie Martin',
                'customer_email' => 'sophie.martin@gmail.com',
                'customer_phone' => '+33 7 12 34 56 78',
                'address' => '8 Boulevard de la Croisette',
                'city' => 'Cannes',
                'postal_code' => '06400',
                'payment_method' => 'card',
                'status' => 'Expédié',
                'items' => [
                    ['product_name' => 'Le Minuit Clutch', 'quantity' => 2, 'color' => '#141414'],
                ],
            ],
            [
                'order_number' => 'AURA-29473',
                'customer_name' => 'Marc-Antoine de la Roche',
                'customer_email' => 'ma.roche@chateau.fr',
                'customer_phone' => '+33 6 88 99 00 11',
                'address' => 'Château du Clos, Route des Vins',
                'city' => 'Bordeaux',
                'postal_code' => '33000',
                'payment_method' => 'paypal',
                'status' => 'Confirmé',
                'items' => [
                    ['product_name' => 'L\'Échappée Weekend', 'quantity' => 1, 'color' => '#5a3a1f'],
                ],
            ],
            [
                'order_number' => 'AURA-29474',
                'customer_name' => 'Léa Chevalier',
                'customer_email' => 'lea.chevalier@sciencespo.fr',
                'customer_phone' => '+33 6 44 21 89 77',
                'address' => '42 Rue des Écoles',
                'city' => 'Paris',
                'postal_code' => '75005',
                'payment_method' => 'delivery',
                'status' => 'En attente',
                'items' => [
                    ['product_name' => 'L\'Aventurier Urbain', 'quantity' => 1, 'color' => '#3c3c3c'],
                ],
            ],
            [
                'order_number' => 'AURA-29475',
                'customer_name' => 'Chloé Bernard',
                'customer_email' => 'chloe.bern@yahoo.fr',
                'customer_phone' => '+33 7 98 76 54 32',
                'address' => '12 Avenue des Alpes',
                'city' => 'Chamonix',
                'postal_code' => '74400',
                'payment_method' => 'card',
                'status' => 'En attente',
                'items' => [
                    ['product_name' => 'Le Cabas Horizon', 'quantity' => 1, 'color' => '#e2ceb8'],
                    ['product_name' => 'Le Studio Minimal', 'quantity' => 1, 'color' => '#a82020'],
                ],
            ],
        ];

        foreach ($orders as $orderData) {
            $items = $orderData['items'];
            $subtotal = 0;

            foreach ($items as $item) {
                $product = $products->firstWhere('name', $item['product_name']);
                if ($product) {
                    $subtotal += $product->price * $item['quantity'];
                }
            }

            $taxAmount = round($subtotal * 0.05, 2);
            $shippingCost = $subtotal >= 300 ? 0 : 25;
            $totalPrice = $subtotal + $taxAmount + $shippingCost;

            $order = Order::create([
                'order_number' => $orderData['order_number'],
                'customer_name' => $orderData['customer_name'],
                'customer_email' => $orderData['customer_email'],
                'customer_phone' => $orderData['customer_phone'],
                'address' => $orderData['address'],
                'city' => $orderData['city'],
                'postal_code' => $orderData['postal_code'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_cost' => $shippingCost,
                'discount_amount' => 0,
                'total_price' => $totalPrice,
                'payment_method' => $orderData['payment_method'],
                'status' => $orderData['status'],
            ]);

            foreach ($items as $item) {
                $product = $products->firstWhere('name', $item['product_name']);
                if ($product) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_color_hex' => $item['color'],
                        'product_image' => $product->images->first()?->url,
                        'price' => $product->price,
                        'quantity' => $item['quantity'],
                    ]);
                }
            }
        }
    }
}
