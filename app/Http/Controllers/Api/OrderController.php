<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Orders", description: "Order management endpoints")]
class OrderController extends Controller
{
    #[OA\Get(path: "/api/orders", summary: "List user's orders", tags: ["Orders"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "status", in: "query", schema: new OA\Schema(type: "string"))], responses: [new OA\Response(response: 200, description: "Orders list")])]
    public function index(Request $request)
    {
        $query = Order::with('items');
        if (!$request->user()->is_admin) $query->where('user_id', $request->user()->id);
        if ($request->filled('status')) $query->where('status', $request->status);

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        return response()->json(['orders' => OrderResource::collection($orders), 'total' => $orders->total(), 'current_page' => $orders->currentPage(), 'last_page' => $orders->lastPage()]);
    }

    #[OA\Get(path: "/api/orders/{id}", summary: "Get order details", tags: ["Orders"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Order details"), new OA\Response(response: 404, description: "Not found")])]
    public function show(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);
        if (!$request->user()->is_admin && $order->user_id !== $request->user()->id) return response()->json(['message' => 'Non autorisé'], 403);
        return response()->json(['order' => new OrderResource($order)]);
    }

    #[OA\Post(path: "/api/orders", summary: "Place a new order", tags: ["Orders"], security: [["sanctum" => []]], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["customer_name", "customer_email", "customer_phone", "address", "city", "postal_code", "payment_method"], properties: [new OA\Property(property: "customer_name", type: "string"), new OA\Property(property: "customer_email", type: "string", format: "email"), new OA\Property(property: "customer_phone", type: "string"), new OA\Property(property: "address", type: "string"), new OA\Property(property: "city", type: "string"), new OA\Property(property: "postal_code", type: "string"), new OA\Property(property: "payment_method", type: "string", enum: ["card", "paypal", "delivery"]), new OA\Property(property: "coupon_code", type: "string"), new OA\Property(property: "notes", type: "string")])), responses: [new OA\Response(response: 201, description: "Order placed successfully"), new OA\Response(response: 400, description: "Cart is empty or validation error")])]
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:10',
            'payment_method' => 'required|in:card,paypal,delivery',
            'coupon_code' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $cartItems = collect();
        if ($request->has('items') && is_array($request->items) && count($request->items) > 0) {
            foreach ($request->items as $reqItem) {
                $product = Product::with('images')->find($reqItem['product_id'] ?? $reqItem['productId'] ?? null);
                if (!$product) continue;
                $cartItems->push((object)[
                    'product_id' => $product->id,
                    'product' => $product,
                    'quantity' => $reqItem['quantity'] ?? 1,
                    'product_color_id' => null,
                    'color' => (object)['hex_code' => $reqItem['color'] ?? null]
                ]);
            }
        } else {
            $cartItems = Cart::with(['product.images', 'color'])->where('user_id', $request->user()->id)->get();
        }

        if ($cartItems->isEmpty()) return response()->json(['message' => 'Le panier est vide'], 400);

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return response()->json(['message' => "Stock insuffisant pour {$item->product->name} (disponible: {$item->product->stock})"], 400);
            }
        }

        $discountAmount = 0;
        $couponCode = null;

        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if (!$coupon || !$coupon->isValid()) return response()->json(['message' => 'Code promo invalide ou expiré'], 400);

            $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
            if ($subtotal < $coupon->min_purchase) return response()->json(['message' => "Minimum d'achat de {$coupon->min_purchase}€ requis"], 400);

            $discountAmount = $coupon->type === 'percentage' ? round($subtotal * ($coupon->value / 100), 2) : $coupon->value;
            $couponCode = $coupon->code;
        }

        return DB::transaction(function () use ($request, $cartItems, $discountAmount, $couponCode) {
            $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
            $taxAmount = round($subtotal * 0.05, 2);
            $shippingCost = $subtotal >= 300 ? 0 : 25;
            $totalPrice = $subtotal + $taxAmount + $shippingCost - $discountAmount;

            $order = Order::create([
                'order_number' => 'AURA-' . rand(10000, 99999),
                'user_id' => $request->user()->id,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'address' => $request->address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'shipping_cost' => $shippingCost,
                'discount_amount' => $discountAmount,
                'total_price' => $totalPrice,
                'payment_method' => $request->payment_method,
                'status' => 'En attente',
                'coupon_code' => $couponCode,
                'notes' => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_color_id' => $item->product_color_id ?? null,
                    'product_name' => $item->product->name,
                    'product_color_hex' => $item->color?->hex_code ?? null,
                    'product_image' => $item->product->images->first()?->url,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ]);
                Product::where('id', $item->product_id)->decrement('stock', $item->quantity);
            }

            if ($couponCode) Coupon::where('code', $couponCode)->increment('uses_count');
            Cart::where('user_id', $request->user()->id)->delete();
            $order->load('items');

            try {
                Mail::to($order->customer_email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Erreur lors de l'envoi de l'e-mail de confirmation pour la commande {$order->id}: " . $e->getMessage());
            }

            return response()->json(['message' => 'Commande enregistrée avec succès', 'order' => new OrderResource($order)], 201);
        });
    }

    #[OA\Put(path: "/api/orders/{id}/status", summary: "Update order status (Admin)", tags: ["Orders"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ["status"], properties: [new OA\Property(property: "status", type: "string", enum: ["En attente", "Confirmé", "Expédié", "Livré", "Annulé"])])), responses: [new OA\Response(response: 200, description: "Status updated"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function updateStatus(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $validator = Validator::make($request->all(), ['status' => 'required|in:En attente,Confirmé,Expédié,Livré,Annulé']);
        if ($validator->fails()) return response()->json(['errors' => $validator->errors()], 422);

        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        if ($request->status === 'Annulé' && $oldStatus !== 'Annulé' && $order->coupon_code) {
            Coupon::where('code', $order->coupon_code)->decrement('uses_count');
        }

        return response()->json(['message' => "Statut mis à jour: {$request->status}", 'order' => new OrderResource($order)]);
    }

    #[OA\Delete(path: "/api/orders/{id}", summary: "Delete order (Admin)", tags: ["Orders"], security: [["sanctum" => []]], parameters: [new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))], responses: [new OA\Response(response: 200, description: "Order deleted"), new OA\Response(response: 403, description: "Unauthorized")])]
    public function destroy(Request $request, $id)
    {
        if (!$request->user() || !$request->user()->is_admin) return response()->json(['message' => 'Non autorisé'], 403);

        $order = Order::findOrFail($id);
        if ($order->coupon_code) {
            Coupon::where('code', $order->coupon_code)->decrement('uses_count');
        }
        foreach ($order->items as $item) {
            Product::where('id', $item->product_id)->increment('stock', $item->quantity);
        }
        $order->delete();

        return response()->json(['message' => 'Commande supprimée et stock restauré']);
    }
}
