<x-mail::message>
# Confirmation de votre commande

Bonjour {{ $order->customer_name }},

Votre commande **{{ $order->order_number }}** a bien été enregistrée et est en cours de préparation.

## Récapitulatif

@foreach($order->items as $item)
- {{ $item->quantity }}x {{ $item->product_name }} ({{ $item->price }} DZD)
@endforeach

**Sous-total:** {{ $order->subtotal }} DZD
**Livraison:** {{ $order->shipping_cost == 0 ? 'Offerte' : $order->shipping_cost . ' DZD' }}
**Total:** {{ $order->total_price }} DZD

Nous vous tiendrons informé(e) dès que votre colis sera expédié.

Merci de votre confiance,
L'équipe {{ config('app.name') }}
</x-mail::message>
